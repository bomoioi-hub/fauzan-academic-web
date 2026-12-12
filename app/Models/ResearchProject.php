<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResearchProject extends Model
{
    use SoftDeletes;

    public const KINDS = ['research' => 'Penelitian', 'project' => 'Proyek', 'community_service' => 'Pengabdian Masyarakat'];
    public const STATUSES = ['planned' => 'Direncanakan', 'ongoing' => 'Berjalan', 'completed' => 'Selesai'];

    protected $fillable = ['title', 'kind', 'role', 'funder', 'start_year', 'end_year', 'status', 'description', 'url', 'sort_order'];

    public function period(): string
    {
        if (! $this->start_year) {
            return '';
        }
        return $this->start_year . ($this->end_year && $this->end_year != $this->start_year ? ' – ' . $this->end_year : ($this->status === 'ongoing' ? ' – ' . __('sekarang') : ''));
    }
}
