<?php

namespace App\Enums;

enum QcStatus: string
{
    case Draft = 'draft';
    case InQc = 'in_qc';
    case NeedsRevision = 'needs_revision';
    case Approved = 'approved';
}
