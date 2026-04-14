<?php

namespace App\Services;

use App\Models\User;
use App\Models\PklApplication;
use App\Models\Journal;
use App\Models\Placement;
use App\Notifications\ApplicationSubmitted;
use App\Notifications\ApplicationApproved;
use App\Notifications\ApplicationRejected;
use App\Notifications\JournalSubmitted;
use App\Notifications\JournalReviewed;
use App\Notifications\PlacementStarted;

class NotificationService
{
    /**
     * Notify school admins about new PKL application
     */
    public static function applicationSubmitted(PklApplication $application)
    {
        // Notify school admins
        $schoolAdmins = User::role('school-admin')->get();
        foreach ($schoolAdmins as $admin) {
            $admin->notify(new ApplicationSubmitted($application));
        }
    }

    /**
     * Notify company when application is approved by school
     */
    public static function applicationSchoolApproved(PklApplication $application)
    {
        // Notify company admin
        if ($application->company && $application->company->user) {
            $application->company->user->notify(new ApplicationApproved($application, 'school'));
        }
    }

    /**
     * Notify student when accepted by company
     */
    public static function applicationCompanyApproved(PklApplication $application)
    {
        // Notify student
        if ($application->student && $application->student->user) {
            $application->student->user->notify(new ApplicationApproved($application, 'company'));
        }
    }

    /**
     * Notify student when application is rejected
     */
    public static function applicationRejected(PklApplication $application, string $rejectedBy = 'school', string $reason = '')
    {
        // Notify student
        if ($application->student && $application->student->user) {
            $application->student->user->notify(new ApplicationRejected($application, $rejectedBy, $reason));
        }
    }

    /**
     * Notify supervisor about new journal
     */
    public static function journalSubmitted(Journal $journal)
    {
        // Notify supervisor
        if ($journal->placement && $journal->placement->supervisor && $journal->placement->supervisor->user) {
            $journal->placement->supervisor->user->notify(new JournalSubmitted($journal));
        }
    }

    /**
     * Notify student about journal review
     */
    public static function journalReviewed(Journal $journal)
    {
        // Notify student
        if ($journal->student && $journal->student->user) {
            $journal->student->user->notify(new JournalReviewed($journal));
        }
    }

    /**
     * Notify student when PKL placement starts
     */
    public static function placementStarted(Placement $placement)
    {
        // Notify student
        if ($placement->student && $placement->student->user) {
            $placement->student->user->notify(new PlacementStarted($placement));
        }
    }
}
