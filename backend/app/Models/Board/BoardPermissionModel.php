<?php

namespace App\Models\Board;

use CodeIgniter\Model;

class BoardPermissionModel extends Model
{
    protected $table      = 'board_permissions';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'board_id',
        'target_type',
        'can_list',
        'can_read',
        'can_write',
        'can_comment',
        'can_file',
    ];

    protected $useTimestamps = true;

    // 게시판 권한 가져오기
    public function getByBoardId(int $boardId): array
    {
        return $this->where('board_id', $boardId)->findAll();
    }
}