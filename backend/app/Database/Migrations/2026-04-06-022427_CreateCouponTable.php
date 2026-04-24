<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCouponTable extends Migration
{
    public function up()
    {
        // 쿠폰 정의
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'comment' => '코드입력형'],
            // 발급 타입: download/code/grade/join
            'issue_type'  => [
                'type'       => 'ENUM',
                'constraint' => ['download', 'code', 'grade', 'join'],
                'default'    => 'download',
            ],
            // 할인 타입: fixed/percent
            'discount_type' => [
                'type'       => 'ENUM',
                'constraint' => ['fixed', 'percent'],
                'default'    => 'fixed',
            ],
            'discount_value' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'max_discount'   => ['type' => 'INT', 'unsigned' => true, 'default' => 0, 'comment' => '최대할인금액 (percent일 때)'],
            // 사용 조건
            'min_order_amount' => ['type' => 'INT', 'unsigned' => true, 'default' => 0, 'comment' => '최소주문금액'],
            // 적용 대상: all/category/product
            'target_type' => [
                'type'       => 'ENUM',
                'constraint' => ['all', 'category', 'product'],
                'default'    => 'all',
            ],
            // 중복 사용
            'is_duplicable'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            // 1인 사용 횟수 제한
            'use_limit_per_user' => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            // 전체 발급 수량 제한 (0=무제한)
            'total_issue_limit'  => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'issued_count'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            // 등급 조건 (grade 타입일 때)
            'grade_code'  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            // 유효기간
            'start_at'    => ['type' => 'DATETIME', 'null' => true],
            'end_at'      => ['type' => 'DATETIME', 'null' => true],
            // 만료 방식: date/days (발급일로부터 N일)
            'expire_type' => [
                'type'       => 'ENUM',
                'constraint' => ['date', 'days'],
                'default'    => 'date',
            ],
            'expire_days' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('code');
        $this->forge->addKey('issue_type');
        $this->forge->addKey('is_active');
        $this->forge->createTable('coupons', false, [
            'ENGINE' => 'InnoDB', 'CHARACTER SET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_general_ci',
        ]);

        // 쿠폰 적용 대상 (카테고리/상품 지정)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'coupon_id'   => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'target_type' => ['type' => 'ENUM', 'constraint' => ['category', 'product']],
            'target_id'   => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('coupon_id');
        $this->forge->addForeignKey('coupon_id', 'coupons', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('coupon_targets', false, [
            'ENGINE' => 'InnoDB', 'CHARACTER SET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_general_ci',
        ]);

        // 회원별 쿠폰 발급 이력
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'coupon_id'   => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'status'      => [
                'type'       => 'ENUM',
                'constraint' => ['unused', 'used', 'expired'],
                'default'    => 'unused',
            ],
            'discount_amount' => ['type' => 'INT', 'unsigned' => true, 'default' => 0, 'comment' => '실제 할인금액'],
            'used_at'     => ['type' => 'DATETIME', 'null' => true],
            'expired_at'  => ['type' => 'DATETIME', 'null' => true],
            'ref_type'    => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'ref_id'      => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'comment' => '주문 ID 등'],
            'issued_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('coupon_id');
        $this->forge->addKey('user_id');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('coupon_id', 'coupons', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id',   'users',   'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('user_coupons', false, [
            'ENGINE' => 'InnoDB', 'CHARACTER SET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_general_ci',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('user_coupons',   true);
        $this->forge->dropTable('coupon_targets', true);
        $this->forge->dropTable('coupons',        true);
    }
}
