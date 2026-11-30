<?php
// app/Controllers/DashboardController.php

namespace App\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use App\Models\Certificate;
use App\Models\ActivityLog;

class DashboardController
{
    public function admin(): void
    {
        require_admin();
        $courseModel      = new Course();
        $participantModel = new Participant();
        $enrollmentModel  = new Enrollment();
        $certModel        = new Certificate();
        $logModel         = new ActivityLog();

        $stats = [
            'total_courses'       => $courseModel->totalCount(),
            'total_participants'  => $participantModel->totalCount(),
            'total_enrollments'   => $enrollmentModel->totalCount(),
            'completed_enrollments'=> $enrollmentModel->completedCount(),
            'certificates_issued' => $certModel->totalCount(),
            'archived_certificates'=> $certModel->archivedCount(),
        ];

        $recentCourses      = $courseModel->getRecent(5);
        $enrollmentStatuses = $enrollmentModel->statusCounts();
        $recentLogs         = $logModel->getAll(8);

        view('dashboard.admin', compact('stats', 'recentCourses', 'enrollmentStatuses', 'recentLogs'));
    }

    public function participant(): void
    {
        require_participant();
        $user        = auth_user();
        $partId      = $user['participant_id'] ?? null;

        if (! $partId) {
            flash_set('error', 'Participant profile not found.');
            redirect('login');
        }

        $enrollmentModel = new Enrollment();
        $certModel       = new Certificate();
        $participantModel = new Participant();

        $participant = $participantModel->findById($partId);
        $enrollments = $enrollmentModel->getByParticipant($partId);
        $certificates= $certModel->getByParticipant($partId);

        view('participant.dashboard', compact('participant', 'enrollments', 'certificates'));
    }
}
