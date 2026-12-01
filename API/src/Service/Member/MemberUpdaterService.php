<?php

namespace Src\Service\Member;

use Src\Infrastructure\Repository\Member\MemberRepository;
use Src\Service\Notification\MemberMailService;

final readonly class MemberUpdaterService
{
    private MemberRepository $repository;
    private MemberMailService $mailService;

    public function __construct()
    {
        $this->repository  = new MemberRepository();
        $this->mailService = new MemberMailService();
    }

    public function updateEstado(int $id, string $estado): void
    {
        $allowed = ['pendiente', 'activo', 'rechazado'];

        if (!in_array($estado, $allowed, true)) {
            throw new \InvalidArgumentException("Estado inválido: $estado");
        }

        // Verificamos que exista antes de actualizar //
        $member = $this->repository->find($id);
        $this->repository->updateEstado($id, $estado);

        // Avisamos por mail solo si el estado cambió a 'activo' o 'rechazado'.
        // try/catch para que un fallo de mail NO rompa la actualización.
        if ($member->estado() === $estado) {
            return;
        }

        try {
            if ($estado === 'activo') {
                $this->mailService->sendApproved($member);
            } elseif ($estado === 'rechazado') {
                $this->mailService->sendRejected($member);
            }
        } catch (\Throwable $e) {
            error_log("[MemberMail] Error enviando mail de decisión: " . $e->getMessage());
        }
    }
}
