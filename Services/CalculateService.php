<?php

class CalculateService
{
    private float $errorThreshold = 7.4;

    public function calculate(array $measurements): array
    {
        $result = [];
        
        $count = count($measurements);

        if ($count === 0) {
            return $result; // нет данных
        }

        usort($measurements, fn($a, $b) => $a['day'] <=> $b['day']); // сортируем по дню

        $result[] = $this->buildNoDataRow($measurements[0]);


        for ($i = 1; $i < $count; $i++) {

            $current = $measurements[$i];

            $previous = $measurements[$i - 1];

            if ($current['v1'] === null
                || $current['v2'] === null
                || $previous['v1'] === null
                || $previous['v2'] === null)
            {
                $result[] = $this->buildNoDataRow($current);
                continue;
            }

            $error = $this->calculateError(
                $current['v1'],
                $previous['v1'],
                $current['v2'],
                $previous['v2']
            );

            if ($error === null) {
                $result[] = $this->buildNoDataRow($current);
                continue;
            }

            $result[] = [
                'day'        => $current['day'],
                'v1'         => $current['v1'],
                'v2'         => $current['v2'],
                'error'      => round($error, 2),
                'isCritical' => $error > $this->errorThreshold,
                'hasData'    => true,
            ];
        }
        
        usort($result, fn($a, $b) => $b['day'] <=> $a['day']);

        return $result;
    }

    private function calculateError(
        float $v1Current,
        float $v1Previous,
        float $v2Current,
        float $v2Previous
    ): ?float {
        $deltaV1 = $v1Current - $v1Previous;
        $deltaV2 = $v2Current - $v2Previous;

        return $deltaV1 === 0.0 ? null : (($deltaV1 - $deltaV2) / $deltaV1) * 100;
    }

    private function buildNoDataRow(array $data): array
    {
        return [
            'day'        => $data['day'],
            'v1'         => $data['v1'],
            'v2'         => $data['v2'],
            'error'      => null,
            'isCritical' => false,
            'hasData'    => false,
        ];
    }
}