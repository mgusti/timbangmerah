<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_photo_to_kkp extends CI_Migration
{
   public function up()
   {
      if (!$this->db->field_exists('photo', 'kkp')) {
         $fields = [
            'photo' => [
               'type' => 'VARCHAR',
               'constraint' => 255,
               'null' => true,
               'default' => null,
               'after' => 'kondisi'
            ]
         ];
         $this->dbforge->add_column('kkp', $fields);
      }
   }

   public function down()
   {
      $this->dbforge->drop_column('kkp', 'photo');
   }
}
