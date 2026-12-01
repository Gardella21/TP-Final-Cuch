<?php

namespace Src\Service\Member;

use Src\Entity\Member\Member;
use Src\Entity\Member\Exception\MemberAlreadyExistsException;
use Src\Infrastructure\Repository\Member\MemberRepository;
use Src\Service\Notification\MemberMailService;

final readonly class MemberCreatorService
{
    private MemberRepository $repository;
    private MemberMailService $mailService;

    public function __construct()
    {
        $this->repository  = new MemberRepository();
        $this->mailService = new MemberMailService();
    }

    public function create(
        string $name,
        string $surname,
        string $dni,
        string $email,
        string $phone,
        string $address,
        string $birthDate
    ): void {
        // Evitamos solicitudes duplicadas con el mismo DNI //
        if ($this->repository->findByDni($dni) !== null) {
            throw new MemberAlreadyExistsException($dni);
        }

        $member = Member::create($name, $surname, $dni, $email, $phone, $address, $birthDate);
        $this->repository->insert($member);

        // Avisamos por mail que recibimos la solicitud.
        // try/catch para que un fallo de mail NO rompa la solicitud.
        try {
            $this->mailService->sendRequestReceived($member);
        } catch (\Throwable $e) {
            error_log("[MemberMail] Error enviando mail de solicitud: " . $e->getMessage());
        }
    }
}
