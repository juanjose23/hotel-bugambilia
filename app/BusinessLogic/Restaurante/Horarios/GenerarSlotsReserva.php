<?php

declare(strict_types=1);

namespace App\BusinessLogic\Restaurante\Horarios;

final class GenerarSlotsReserva
{
    /** @var array<string, string> */
    private const array RANGOS_POR_DEFECTO = [
        'Desayuno' => '07:00 - 10:30 AM',
        'Almuerzo' => '12:00 - 03:30 PM',
        'Cena' => '06:00 - 10:00 PM',
    ];

    /**
     * @param  array<string, mixed>  $metaDatos
     * @return list<array{hora: string, turno: string}>
     */
    public function ejecutar(array $metaDatos, int $intervaloPorDefecto = 60): array
    {
        $intervalo = $this->resolverIntervalo($metaDatos, $intervaloPorDefecto);
        $rangos = $this->rangosConfigurados($metaDatos);

        $slots = $this->generarDesdeRangos($rangos, $intervalo);

        if ($slots === []) {
            $slots = $this->generarDesdeRangos(self::RANGOS_POR_DEFECTO, $intervalo);
        }

        return $slots;
    }

    /**
     * @param  array<string, mixed>  $metaDatos
     * @return array<string, string>
     */
    private function rangosConfigurados(array $metaDatos): array
    {
        $definiciones = [
            'Desayuno' => $metaDatos['horario_desayuno'] ?? null,
            'Almuerzo' => $metaDatos['horario_almuerzo'] ?? null,
            'Cena' => $metaDatos['horario_cena'] ?? null,
        ];

        $rangos = [];

        foreach ($definiciones as $turno => $horario) {
            if (is_string($horario) && trim($horario) !== '') {
                $rangos[$turno] = $horario;
            }
        }

        return $rangos;
    }

    /**
     * @param  array<string, mixed>  $metaDatos
     */
    private function resolverIntervalo(array $metaDatos, int $porDefecto): int
    {
        $intervalo = $metaDatos['intervalo_reservas_minutos'] ?? null;

        if (is_numeric($intervalo)) {
            $minutos = (int) $intervalo;

            if ($minutos >= 15 && $minutos <= 240) {
                return $minutos;
            }
        }

        return max(15, $porDefecto);
    }

    /**
     * @param  array<string, string>  $rangos
     * @return list<array{hora: string, turno: string}>
     */
    private function generarDesdeRangos(array $rangos, int $intervalo): array
    {
        $slots = [];

        foreach ($rangos as $turno => $horario) {
            $rango = $this->parsearRango($horario);

            if ($rango === null) {
                continue;
            }

            foreach ($this->generarHoras($rango['inicio'], $rango['fin'], $intervalo) as $hora) {
                $slots[] = ['hora' => $hora, 'turno' => $turno];
            }
        }

        usort($slots, static fn (array $a, array $b): int => strcmp($a['hora'], $b['hora']));

        return $slots;
    }

    /**
     * @return array{inicio: int, fin: int}|null
     */
    private function parsearRango(string $horario): ?array
    {
        $normalizado = str_replace(['–', '—'], '-', mb_strtolower(trim($horario)));

        if (preg_match('/(\d{1,2})[:.](\d{2})\s*(am|pm)?\s*-\s*(\d{1,2})[:.](\d{2})\s*(am|pm)?/', $normalizado, $partes, PREG_UNMATCHED_AS_NULL) !== 1) {
            return null;
        }

        $inicioHora = (int) $partes[1];
        $inicioMinuto = (int) $partes[2];
        $finHora = (int) $partes[4];
        $finMinuto = (int) $partes[5];
        $inicioMeridiano = $partes[3];
        $finMeridiano = $partes[6];

        if ($inicioMeridiano === null && $finMeridiano !== null) {
            $inicioMeridiano = $finMeridiano;
        }

        if ($finMeridiano === null && $inicioMeridiano !== null) {
            $finMeridiano = $inicioMeridiano;
        }

        $inicio = $this->aMinutos($inicioHora, $inicioMinuto, $inicioMeridiano);
        $fin = $this->aMinutos($finHora, $finMinuto, $finMeridiano);

        if ($fin <= $inicio && $inicio >= 720 && $inicio - 720 < $fin) {
            $inicio -= 720;
        }

        if ($fin <= $inicio) {
            return null;
        }

        return ['inicio' => $inicio, 'fin' => $fin];
    }

    private function aMinutos(int $hora, int $minuto, ?string $meridiano): int
    {
        if ($meridiano === 'pm' && $hora < 12) {
            $hora += 12;
        }

        if ($meridiano === 'am' && $hora === 12) {
            $hora = 0;
        }

        return ($hora * 60) + $minuto;
    }

    /**
     * @return list<string>
     */
    private function generarHoras(int $inicio, int $fin, int $intervalo): array
    {
        $horas = [];

        for ($minuto = $inicio; $minuto < $fin; $minuto += $intervalo) {
            $horas[] = sprintf('%02d:%02d', intdiv($minuto, 60), $minuto % 60);
        }

        return $horas;
    }
}
