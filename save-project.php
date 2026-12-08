<?php

function saveProject($db, $clientId, $title, $description, $skills, $budget)
{

    $names = [];

    foreach (explode(',', $skills) as $item) {
        $name = trim($item);

        if ($name === '') {
            continue;
        }

        if (mb_strlen($name, 'UTF-8') > 100) {
            return 'Each skill must be 100 characters or fewer.';
        }

        $names[] = $name;
    }

    if (empty($names)) {
        return 'Enter at least one required skill.';
    }


    $db->beginTransaction();

    try {
        $project = $db->prepare(
            'INSERT INTO projects (client_id, title, description, skills, budget)
             VALUES (?, ?, ?, ?, ?)'
        );
        $project->execute([$clientId, $title, $description, $skills, $budget]);
        $projectId = $db->lastInsertId();

        $saveSkill = $db->prepare(
            'INSERT INTO ai_skills (name) VALUES (?)
             ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)'
        );

        $linkSkill = $db->prepare(
            'INSERT INTO project_skills (project_id, skill_id) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE skill_id = VALUES(skill_id)'
        );

        foreach ($names as $name) {
    
            $saveSkill->execute([$name]);
            $skillId = $db->lastInsertId();
            $linkSkill->execute([$projectId, $skillId]);
        }

        $db->commit();
        return '';
    } catch (PDOException $e) {
        $db->rollBack();
        error_log($e->getMessage());
        return 'Your project could not be saved. Please try again.';
    }
}
