<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\User;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/*
@implements ProcessorInterface<User, User>
*/
final class UserPasswordHasher implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<User,User> $persistProcessor
     */
    public function __construct(
        #[
            Autowire(
                service: "api_platform.doctrine.orm.state.persist_processor",
            ),
        ]
        private ProcessorInterface $persistProcessor,
        private UserPasswordHasherInterface $passwordHasher,
    ) {}

    public function process(
        mixed $data,
        Operation $operation,
        array $uriVariables = [],
        array $context = [],
    ): mixed {
        if ($data instanceof User && $data->getPassword()) {
            $hashedPassword = $this->passwordHasher->hashPassword(
                $data,
                $data->getPassword(),
            );
            $data->setPassword($hashedPassword);
        }

        return $this->persistProcessor->process(
            $data,
            $operation,
            $uriVariables,
            $context,
        );
    }
}
