# Symfony Messenger Bundle

## Compatibility

The bundle supports PHP 8.3 or later and Symfony 6.4, 7.4, or 8.1 and later 8.x releases. Symfony 8 requires PHP 8.4 or later and `pccomponentes/ddd-logging:^4.0`. Symfony 6.4 and 7.4 can also use `ddd-logging` 3.2.

The serializers encode the retry count as a string and omit correlation and reply headers when they have no value. Decoding still accepts integer retry counts and RabbitMQ dead-letter headers.

## Development

The PHP 8.4 Docker environment includes the AMQP extension and runs PHPUnit 13, which requires PHP 8.4.1 or later. Run `make build composer-install` to install development dependencies and the Git hooks. Run `make grumphp` to execute the checks, including PHPStan and PHPUnit.

The Symfony 8 CI jobs use the pinned [ddd-logging 4 candidate](https://github.com/PcComponentes/ddd-logging/pull/35) until the release is available through Composer.
