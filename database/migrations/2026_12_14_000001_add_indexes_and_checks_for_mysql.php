<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Índices para as consultas mais usadas e regras (CHECK) no MySQL/MariaDB.
 *
 * Pensada para correr numa base de dados que já tem dados:
 * - só acrescenta índices e regras, não altera nem apaga dados;
 * - cada passo verifica se já existe, por isso pode voltar a correr
 *   sem erro se uma execução anterior parou a meio (o MySQL não
 *   desfaz alterações de estrutura dentro de transações);
 * - uma regra CHECK só é criada se nenhuma linha atual a violar.
 */
return new class extends Migration {
 private const INDEXES = [
  'products' => [
   'products_name_index' => ['name'],
   'products_category_created_index' => ['category_id', 'created_at'],
  ],
  'orders' => [
   'orders_user_created_index' => ['user_id', 'created_at'],
   'orders_status_created_index' => ['status', 'created_at'],
  ],
  'repair_requests' => [
   'repair_requests_status_created_index' => ['status', 'created_at'],
  ],
 ];

 private function checks(): array {
  return [
   'products' => [
    'products_price_check' => 'price >= 0',
   ],
   'orders' => [
    'orders_total_check' => 'total >= 0',
    'orders_status_check' => "status IN ('pendente','em_preparacao','enviada','concluida','cancelada')",
   ],
   'order_items' => [
    'order_items_quantity_check' => 'quantity > 0',
    'order_items_unit_price_check' => 'unit_price >= 0',
   ],
   'repair_requests' => [
    'repair_requests_status_check' => "status IN ('recebido','em_analise','orcamento_enviado','em_reparacao','concluido','cancelado')",
   ],
  ];
 }

 public function up(): void {
  foreach (self::INDEXES as $table => $indexes) {
   foreach ($indexes as $name => $columns) {
    if (!Schema::hasIndex($table, $name)) {
     Schema::table($table, fn (Blueprint $t) => $t->index($columns, $name));
    }
   }
  }

  if (!$this->isMysql()) {
   return; // SQLite não permite acrescentar CHECK a tabelas existentes.
  }

  foreach ($this->checks() as $table => $checks) {
   foreach ($checks as $name => $expression) {
    if ($this->constraintExists($table, $name)) {
     continue;
    }
    $invalid = DB::table($table)->whereRaw("NOT ($expression)")->count();
    if ($invalid > 0) {
     fwrite(STDERR, "Aviso: {$name} não foi criada porque {$invalid} linha(s) de {$table} não cumprem: {$expression}\n");
     continue;
    }
    DB::statement("ALTER TABLE `{$table}` ADD CONSTRAINT `{$name}` CHECK ({$expression})");
   }
  }
 }

 public function down(): void {
  if ($this->isMysql()) {
   foreach ($this->checks() as $table => $checks) {
    foreach (array_keys($checks) as $name) {
     if ($this->constraintExists($table, $name)) {
      DB::statement("ALTER TABLE `{$table}` DROP CONSTRAINT `{$name}`");
     }
    }
   }
  }
  foreach (self::INDEXES as $table => $indexes) {
   foreach ($indexes as $name => $columns) {
    if (Schema::hasIndex($table, $name)) {
     // No MySQL, um índice composto que começa pela chave estrangeira passa a
     // servir essa chave. Repõe um índice simples antes de o apagar.
     $fkColumn = $columns[0];
     if (str_ends_with($fkColumn, '_id') && !Schema::hasIndex($table, [$fkColumn])) {
      Schema::table($table, fn (Blueprint $t) => $t->index([$fkColumn]));
     }
     Schema::table($table, fn (Blueprint $t) => $t->dropIndex($name));
    }
   }
  }
 }

 private function isMysql(): bool {
  return in_array(DB::getDriverName(), ['mysql', 'mariadb'], true);
 }

 private function constraintExists(string $table, string $name): bool {
  return DB::table('information_schema.TABLE_CONSTRAINTS')
   ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
   ->where('TABLE_NAME', $table)
   ->where('CONSTRAINT_NAME', $name)
   ->exists();
 }
};
