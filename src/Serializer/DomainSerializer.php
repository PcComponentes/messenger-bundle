<?php
declare(strict_types=1);

namespace PcComponentes\SymfonyMessengerBundle\Serializer;

use PcComponentes\Ddd\Domain\Model\ValueObject\Uuid;
use PcComponentes\Ddd\Util\Message\Message;
use PcComponentes\DddLogging\DomainTrace\Tracker;
use Ramsey\Uuid\Uuid as RamseyUuid;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Stamp\RedeliveryStamp;
use Symfony\Component\Messenger\Transport\Serialization\SerializerInterface;

abstract class DomainSerializer implements SerializerInterface
{
    protected function __construct(private Tracker $tracker)
    {
    }

    protected function tracker(): Tracker
    {
        return $this->tracker;
    }

    /** @return array<string, string> */
    protected function encodeHeaders(Envelope $envelope): array
    {
        return \array_filter(
            [
                'Content-Type' => 'application/json',
                'x-correlation-id' => $this->tracker()->correlationId(),
                'x-reply-to' => $this->tracker()->replyTo(),
                'x-retry-count' => (string) $this->extractEnvelopeRetryCount($envelope),
            ],
            static fn (?string $value): bool => null !== $value,
        );
    }

    protected function obtainDomainTrace(Message $message, array $encodedEnvelope): void
    {
        $this->tracker->assignCorrelationId(
            $this->getCorrelationId($encodedEnvelope),
            $message->messageId(),
        );

        $replyTo = $this->getReplyTo($encodedEnvelope);

        if (null === $replyTo) {
            return;
        }

        $this->tracker->assignReplyTo(
            $replyTo,
            $message->messageId(),
        );
    }

    protected function extractHeaderRetryCount(array $encodedEnvelope): int
    {
        return (int) ($encodedEnvelope['headers']['x-retry-count'] ?? 0);
    }

    protected function buildRetryCountFromDeathHeader(array $encodedEnvelope): int
    {
        $deaths = $encodedEnvelope['headers']['x-death'] ?? [];

        if (false === \is_array($deaths)) {
            return 0;
        }

        $retryCount = 0;

        foreach ($deaths as $death) {
            if (false === \is_array($death) || false === \array_key_exists('count', $death)) {
                continue;
            }

            $retryCount += (int) $death['count'];
        }

        return $retryCount;
    }

    protected function extractEnvelopeRetryCount(Envelope $envelope): int
    {
        $retryCountStamp = $envelope->last(RedeliveryStamp::class);

        return $retryCountStamp?->getRetryCount() ?? 0;
    }

    private function getCorrelationId(array $encodedEnvelope): string
    {
        $correlationId = $encodedEnvelope['headers']['x-correlation-id'] ?? null;

        if (true === \is_string($correlationId) && true === RamseyUuid::isValid($correlationId)) {
            return $correlationId;
        }

        return Uuid::v4()->value();
    }

    private function getReplyTo(array $encodedEnvelope): ?string
    {
        return $encodedEnvelope['headers']['x-reply-to'] ?? null;
    }
}
