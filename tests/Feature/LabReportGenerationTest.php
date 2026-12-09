<?php

namespace Tests\Feature;

use App\Models\ResearchProject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class LabReportGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_project_member_can_fetch_structured_lab_report_payload(): void
    {
        $owner = User::factory()->create(['name' => 'Hafizur Rahman Provat']);
        $coauthor = User::factory()->create(['name' => 'Nusrat Jahan Shoshe']);

        $project = ResearchProject::create([
            'owner_id' => $owner->id,
            'title' => 'Adaptive Learning in Distributed Teams',
            'discipline' => 'Software Engineering',
            'methodology' => 'Design Science Research',
            'research_question' => 'How does context-grounded AI reduce research coordination errors?',
            'expected_outcome' => 'A verifiable collaborative research workspace.',
            'ethics_status' => 'approved',
            'progress' => 75,
        ]);

        $project->members()->attach([
            $owner->id => ['role' => 'student'],
            $coauthor->id => ['role' => 'co-author'],
        ]);

        $project->citations()->create([
            'key' => 'hevner2004',
            'in_text_tag' => '[1]',
            'title' => 'Design Science in Information Systems Research',
            'authors' => 'Hevner et al.',
            'year' => '2004',
        ]);

        $project->documentVersions()->create([
            'author_id' => $owner->id,
            'version_number' => 1,
            'content' => ['text' => 'Initial experimental draft for Co-Auth evaluation.'],
        ]);

        $response = $this->actingAs($owner)
            ->getJson("/api/v1/projects/{$project->id}/lab-report");

        $response->assertOk()
            ->assertJsonPath('data.metrics.title', 'Adaptive Learning in Distributed Teams')
            ->assertJsonPath('data.metrics.member_count', 2)
            ->assertJsonPath('data.metrics.citation_count', 1)
            ->assertJsonPath('data.metrics.version_count', 1);

        $html = $response->json('data.html');
        $this->assertStringContainsString('1. Introduction', $html);
        $this->assertStringContainsString('2. Requirements Analysis', $html);
        $this->assertStringContainsString('3. Software Requirements Specification (SRS)', $html);
        $this->assertStringContainsString('4. System Design', $html);
        $this->assertStringContainsString('5. Implementation', $html);
        $this->assertStringContainsString('6. Results and Discussion', $html);
        $this->assertStringContainsString('7. Student Contributions and Team Collaboration', $html);
        $this->assertStringContainsString('8. Conclusion', $html);
        $this->assertStringContainsString('Hafizur Rahman Provat', $html);
    }

    public function test_system_exports_valid_ooxml_docx_lab_report(): void
    {
        $owner = User::factory()->create(['name' => 'Research Lead']);
        $project = ResearchProject::create([
            'owner_id' => $owner->id,
            'title' => 'Co-Auth Verification Study',
            'discipline' => 'Computer Science',
            'methodology' => 'Empirical Experimentation',
        ]);
        $project->members()->attach($owner->id, ['role' => 'student']);

        $response = $this->actingAs($owner)
            ->get("/api/v1/projects/{$project->id}/export/lab-report?format=docx");

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $tmpZip = tempnam(sys_get_temp_dir(), 'test_docx_');
        $this->assertNotFalse($tmpZip);
        file_put_contents($tmpZip, $response->getContent());

        $zip = new ZipArchive;
        $opened = $zip->open($tmpZip);
        $this->assertTrue($opened === true);

        $documentXml = $zip->getFromName('word/document.xml');
        $stylesXml = $zip->getFromName('word/styles.xml');
        $settingsXml = $zip->getFromName('word/settings.xml');

        $zip->close();
        @unlink($tmpZip);

        $this->assertIsString($documentXml);
        $this->assertIsString($stylesXml);
        $this->assertIsString($settingsXml);
        $this->assertStringContainsString('Co-Auth Verification Study', $documentXml);
        $this->assertStringContainsString('TOC \\o', $documentXml);
        $this->assertStringContainsString('FR-01', $documentXml);
        $this->assertStringContainsString('Heading1', $stylesXml);
        $this->assertStringContainsString('updateFields', $settingsXml);
    }

    public function test_system_exports_markdown_lab_report_and_blocks_non_members(): void
    {
        $owner = User::factory()->create();
        $outsider = User::factory()->create();
        $project = ResearchProject::create([
            'owner_id' => $owner->id,
            'title' => 'Private Lab Workspace',
        ]);
        $project->members()->attach($owner->id, ['role' => 'student']);

        $this->actingAs($outsider)
            ->getJson("/api/v1/projects/{$project->id}/lab-report")
            ->assertForbidden();

        $mdResponse = $this->actingAs($owner)
            ->get("/api/v1/projects/{$project->id}/export/lab-report?format=md");

        $mdResponse->assertOk()
            ->assertHeader('Content-Type', 'text/markdown; charset=utf-8');

        $this->assertStringContainsString('# Lab Report: Private Lab Workspace', $mdResponse->getContent());
        $this->assertStringContainsString('## 5. Implementation', $mdResponse->getContent());
    }
}
