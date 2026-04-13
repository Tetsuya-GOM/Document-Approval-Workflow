<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Document;
use App\Models\Approval;
use App\Models\User;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doc1 = Document::create([
            'title' => 'Project Proposal',
            'content' => 'This is a detailed project proposal for the new software development initiative.',
            'status' => 'pending',
            'user_id' => 1,
        ]);

        $doc2 = Document::create([
            'title' => 'Budget Report',
            'content' => 'Quarterly budget report showing financial performance and projections.',
            'status' => 'pending',
            'user_id' => 2,
        ]);

        $doc3 = Document::create([
            'title' => 'Employee Handbook',
            'content' => 'Updated employee handbook with new policies and procedures.',
            'status' => 'approved',
            'user_id' => 1,
        ]);

        $doc4 = Document::create([
            'title' => 'Security Policy',
            'content' => 'Comprehensive security policy document for all employees.',
            'status' => 'pending',
            'user_id' => 3,
        ]);

        $doc5 = Document::create([
            'title' => 'Budget Report Q1',
            'content' => 'First quarter budget report with financial analysis.',
            'status' => 'approved',
            'user_id' => 3,
        ]);

        Approval::create([
            'document_id' => $doc1->id,
            'approver_id' => 2,
            'status' => 'pending',
            'level' => 1,
        ]);

        Approval::create([
            'document_id' => $doc1->id,
            'approver_id' => 3,
            'status' => 'pending',
            'level' => 2,
        ]);

        Approval::create([
            'document_id' => $doc2->id,
            'approver_id' => 1,
            'status' => 'pending',
            'level' => 1,
        ]);

        Approval::create([
            'document_id' => $doc3->id,
            'approver_id' => 2,
            'status' => 'approved',
            'comments' => 'All policies look good. Approved.',
            'level' => 1,
        ]);

        Approval::create([
            'document_id' => $doc3->id,
            'approver_id' => 3,
            'status' => 'approved',
            'comments' => 'Final approval granted.',
            'level' => 2,
        ]);

        Approval::create([
            'document_id' => $doc4->id,
            'approver_id' => 2,
            'status' => 'pending',
            'level' => 1,
        ]);

        Approval::create([
            'document_id' => $doc4->id,
            'approver_id' => 3,
            'status' => 'pending',
            'level' => 2,
        ]);

        Approval::create([
            'document_id' => $doc5->id,
            'approver_id' => 2,
            'status' => 'approved',
            'comments' => 'Budget looks good. Approved.',
            'level' => 1,
        ]);

        Approval::create([
            'document_id' => $doc5->id,
            'approver_id' => 3,
            'status' => 'approved',
            'comments' => 'Final approval for Q1 budget.',
            'level' => 2,
        ]);
    }
}
