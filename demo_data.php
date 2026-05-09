<?php
require_once "config.php";

try {
    $password = password_hash("123456", PASSWORD_DEFAULT);

    $stmtUser = $pdo->prepare("
        INSERT INTO users (username, email, password, role)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            id = LAST_INSERT_ID(id),
            username = VALUES(username),
            password = VALUES(password),
            role = VALUES(role)
    ");

    $stmtUser->execute(["agent_admin", "agent@ista.ma", $password, "agent"]);
    $agentId = (int) $pdo->lastInsertId();

    $stmtUser->execute(["etudiant_ahmed", "ahmed@ista.ma", $password, "etudiant"]);
    $ahmedUserId = (int) $pdo->lastInsertId();

    $stmtUser->execute(["etudiant_sara", "sara@ista.ma", $password, "etudiant"]);
    $saraUserId = (int) $pdo->lastInsertId();

    $stmtStudent = $pdo->prepare("
        INSERT INTO students (
            firstname,
            lastname,
            date_of_birth,
            code_student,
            cin,
            filiere,
            user_id
        )
        VALUES (?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            id = LAST_INSERT_ID(id),
            firstname = VALUES(firstname),
            lastname = VALUES(lastname),
            date_of_birth = VALUES(date_of_birth),
            code_student = VALUES(code_student),
            cin = VALUES(cin),
            filiere = VALUES(filiere),
            user_id = VALUES(user_id)
    ");

    $stmtStudent->execute([
        "Ahmed",
        "Bennani",
        "2004-05-10",
        "DEV101-22",
        "AB12345",
        "Developpement Digital",
        $ahmedUserId
    ]);
    $ahmedStudentId = (int) $pdo->lastInsertId();

    $stmtStudent->execute([
        "Sara",
        "El Amrani",
        "2003-11-20",
        "DEV102-23",
        "CD67890",
        "Developpement Digital",
        $saraUserId
    ]);
    $saraStudentId = (int) $pdo->lastInsertId();

    $stmtDeleteDemoAttestations = $pdo->prepare("
        DELETE FROM attestations
        WHERE student_id IN (?, ?)
    ");
    $stmtDeleteDemoAttestations->execute([$ahmedStudentId, $saraStudentId]);

    $stmtAttestation = $pdo->prepare("
        INSERT INTO attestations (
            student_id,
            agent_id,
            created_at,
            validated_at
        )
        VALUES (?, ?, NOW(), ?)
    ");

    $stmtAttestation->execute([$ahmedStudentId, $agentId, null]);
    $stmtAttestation->execute([$saraStudentId, $agentId, date("Y-m-d H:i:s")]);

    echo "<h1>Donn&eacute;es de test ins&eacute;r&eacute;es avec succ&egrave;s.</h1>";
    echo "<p>Le script met &agrave; jour seulement les comptes et profils de d&eacute;monstration.</p>";

    echo "<h2>Comptes de test</h2>";
    echo "<p><strong>Agent:</strong> agent@ista.ma / 123456</p>";
    echo "<p><strong>&Eacute;tudiant Ahmed:</strong> ahmed@ista.ma / 123456</p>";
    echo "<p><strong>&Eacute;tudiante Sara:</strong> sara@ista.ma / 123456</p>";

    echo '<br>';
    echo '<a href="index.php">Aller &agrave; la connexion</a>';
} catch (PDOException $e) {
    die("Erreur demo_data : " . $e->getMessage());
}
