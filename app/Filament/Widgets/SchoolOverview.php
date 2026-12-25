<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Courses\CourseResource;
use App\Filament\Resources\Enrollments\EnrollmentResource;
use App\Filament\Resources\Students\StudentResource;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SchoolOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Campus overview';

    protected ?string $description = 'A quick look at the school records you manage.';

    protected function getStats(): array
    {
        return [
            Stat::make('Students', Student::query()->count())
                ->description('Student profiles')
                ->descriptionIcon(Heroicon::OutlinedAcademicCap)
                ->color('primary')
                ->url(StudentResource::getUrl('index')),
            Stat::make('Courses', Course::query()->count())
                ->description('Courses in the catalog')
                ->descriptionIcon(Heroicon::OutlinedBookOpen)
                ->color('success')
                ->url(CourseResource::getUrl('index')),
            Stat::make('Enrollments', Enrollment::query()->count())
                ->description('Student course registrations')
                ->descriptionIcon(Heroicon::OutlinedClipboardDocumentList)
                ->color('info')
                ->url(EnrollmentResource::getUrl('index')),
        ];
    }
}
