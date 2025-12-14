<?php

require_once __DIR__ . '\Services\DataProviderService.php';
require_once __DIR__ . '\Services\CalculateService.php';

$dataProvider = new DataProvider();
$calculateService = new CalculateService();

// Получаем сырые данные
$measurements = $dataProvider->getMeasurements();

// Прогоняем через бизнес-логику
$result = $calculateService->calculate($measurements);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Показания датчиков</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>День</th>
                <th>V1</th>
                <th>V2</th>
                <th>%</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($result as $row): ?>
                <tr>
                    <td><?= $row['day'] ?></td>
                    <td><?= !empty($row['v1']) ? $row['v1'] : 'данные отсутствуют' ?></td>
                    <td><?= !empty($row['v2']) ? $row['v2'] : 'данные отсутствуют' ?></td>
                    <td<?php if ($row['isCritical']): ?> class="critical"<?php endif; ?>>
                        <?= $row['hasData'] ? $row['error'] : 'данные отсутствуют' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>