<?php

namespace Modules\ResumeModule\Services;

class ResumeService
{
    public function data(): array
    {
        return [
            'title' => 'Resume Builder',
            'description' => 'Biodata and resume manager with live preview, multiple templates, editable sections, education, experience, and PDF download pipeline.',
            'cards' => [
                ['Live preview', 'Render professional templates while editing content.'],
                ['Editable sections', 'Profile, work experience, education, skills, certificates, and social links.'],
                ['PDF export', 'Ready for Dompdf, Browsershot, or a queued PDF rendering service.'],
            ],
        ];
    }
}
