<?php
// Sidney : This saves the insurance box, which is required from patient-save.php inside its transaction right before $pdo->commit().
// Uses $id (the saved patientID), $pdo, and val() from patient-save.php
// Any InvalidArgumentException here rolls back the whole patient save
$raw = $_POST['policies'] ?? [];
if (!is_array($raw) || count($raw) > 10) throw new InvalidArgumentException('Invalid insurance policies.');

$validPlans = query('SELECT planCode FROM Insurance_Plan')->fetchAll(PDO::FETCH_COLUMN);
$newPolicies = [];
foreach ($raw as $row) {
    if (!is_array($row)) throw new InvalidArgumentException('Invalid insurance policy.');
    $pol = [
        'planCode'           => val($row, 'planCode', 10, true),
        'memberID'           => val($row, 'memberID', 20, true),
        'groupNum'           => val($row, 'groupNum', 20),
        'status'             => val($row, 'status', 10, true),
        'policyHolder'       => val($row, 'policyHolder', 80, true),
        'policyRelationship' => val($row, 'policyRelationship', 10, true),
    ];
    if (!in_array($pol['planCode'], $validPlans, true)) throw new InvalidArgumentException('Unknown insurance plan.');
    if (!in_array($pol['status'], POLICY_STATUSES, true)) throw new InvalidArgumentException('Invalid policy status.');
    if (!in_array($pol['policyRelationship'], POLICY_RELATIONSHIPS, true)) throw new InvalidArgumentException('Invalid policy relationship.');
    $key = mb_strtolower($pol['planCode'] . '|' . $pol['memberID']);
    if (isset($newPolicies[$key])) throw new InvalidArgumentException('The same plan and member ID are entered twice.');
    // planCode + memberID is the primary key, so it can't already belong to another patient.
    if (query('SELECT 1 FROM Insurance_Policy WHERE planCode = ? AND memberID = ? AND patientID <> ?',
              [$pol['planCode'], $pol['memberID'], $id])->fetchColumn()) {
        throw new InvalidArgumentException('Member ID ' . $pol['memberID'] . ' is already on file for another patient under that plan.');
    }
    $newPolicies[$key] = $pol;
}

// Replaces the patient's policies with what was submitted (essentially and "update" function, similar to the allergies/conditions section)
query('DELETE FROM Insurance_Policy WHERE patientID = ?', [$id]);
foreach ($newPolicies as $pol) {
    query('INSERT INTO Insurance_Policy (planCode, memberID, groupNum, status, policyHolder, policyRelationship, patientID)
           VALUES (?, ?, ?, ?, ?, ?, ?)',
          [$pol['planCode'], $pol['memberID'], $pol['groupNum'], $pol['status'], $pol['policyHolder'], $pol['policyRelationship'], $id]);
}
