<?php

function jourReservations($date, DateTimeZone $fuseau): DateTimeImmutable
{
    if (is_string($date) && preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $date)) {
        $jour = DateTimeImmutable::createFromFormat('!Y-m-d', $date, $fuseau);
        if ($jour !== false && $jour->format('Y-m-d') === $date && substr($date, 0, 4) !== '0000') {
            return $jour;
        }
    }

    return new DateTimeImmutable('today', $fuseau);
}

function sallesMRBS(PDO $cnx): array
{
    $zones = [];
    foreach ($cnx->query('SELECT * FROM mrbs_area', PDO::FETCH_ASSOC) as $zone) {
        if (empty($zone['disabled'])) {
            $zones[(int) $zone['id']] = $zone['area_name'];
        }
    }

    // Les anciens schémas MRBS ne possèdent pas de colonne disabled.
    $salles = [];
    foreach ($cnx->query('SELECT * FROM mrbs_room ORDER BY room_name, id', PDO::FETCH_ASSOC) as $salle) {
        if (empty($salle['disabled']) && isset($zones[(int) $salle['area_id']])) {
            $salles[(int) $salle['id']] = [
                'zone' => $zones[(int) $salle['area_id']],
                'nom' => $salle['room_name'],
            ];
        }
    }

    return $salles;
}

function occupationsMRBS(PDO $cnx, DateTimeImmutable $jour, array $salles, ?string $reservant = null): array
{
    if (!$salles) {
        return [];
    }

    $parametres = [
        $jour->modify('+1 day')->getTimestamp(),
        $jour->getTimestamp(),
    ];
    $sql = 'SELECT room_id, start_time, end_time';
    if ($reservant !== null) {
        $sql .= ', create_by';
    }
    $sql .= ' FROM mrbs_entry WHERE start_time < ? AND end_time > ?';
    if (count($salles) === 1) {
        $sql .= ' AND room_id = ?';
        $parametres[] = array_key_first($salles);
    }
    if ($reservant !== null) {
        $sql .= ' AND create_by = ?';
        $parametres[] = $reservant;
    }
    $sql .= ' ORDER BY start_time, room_id, end_time';

    $requete = $cnx->prepare($sql);
    $requete->execute($parametres);
    $occupations = [];
    while ($entree = $requete->fetch(PDO::FETCH_ASSOC)) {
        $salle = $salles[(int) $entree['room_id']] ?? null;
        // MRBS compare les noms des réservants sans tenir compte de la casse.
        if ($salle === null || ($reservant !== null && strcasecmp((string) $entree['create_by'], $reservant) !== 0)) {
            continue;
        }

        $occupations[] = $salle + [
            'salle_id' => (int) $entree['room_id'],
            'debut' => $jour->setTimestamp((int) $entree['start_time']),
            'fin' => $jour->setTimestamp((int) $entree['end_time']),
        ];
    }

    return $occupations;
}

function digicodesDesReservations(PDO $cnx, array $occupations): array
{
    $salles = array_values(array_unique(array_column($occupations, 'salle_id')));
    if (!$salles) {
        return [];
    }

    $parametres = implode(', ', array_fill(0, count($salles), '?'));
    $requete = $cnx->prepare(
        'SELECT association.room_id, code.numDigicode
         FROM sesame_room_digicode AS association
         JOIN mrbs_digicode AS code ON code.id = association.digicode_id
         WHERE association.room_id IN ('.$parametres.')'
    );
    $requete->execute($salles);

    return $requete->fetchAll(PDO::FETCH_KEY_PAIR);
}
