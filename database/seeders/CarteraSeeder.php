<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Poliza;
use App\Models\Vendedor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CarteraSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = database_path('seeders/data/cartera_seed.json');
        if (! File::exists($jsonPath)) {
            $this->command?->warn("No se encontró {$jsonPath}");
            return;
        }

        $data = json_decode(File::get($jsonPath), true);

        // 1. Vendedores
        $vendedoresByNick = [];
        foreach ($data['vendedores'] ?? [] as $row) {
            $nick = trim((string) ($row['Nick_Vendedor'] ?? ''));
            if ($nick === '') {
                continue;
            }

            $vendedor = Vendedor::updateOrCreate(
                ['nick' => $nick],
                [
                    'nombre_completo' => $this->clean($row['Nombre_Completo (Completar)'] ?? null),
                    'dni_cuit' => $this->clean($row['DNI_CUIT (Completar)'] ?? null),
                    'telefono' => $this->clean($row['Telefono (Completar)'] ?? null),
                    'email' => $this->clean($row['Email (Completar)'] ?? null),
                    'porcentaje_comision' => is_numeric($row['% Comision (Completar)'] ?? null)
                        ? (float) $row['% Comision (Completar)']
                        : null,
                    'estado' => $this->clean($row['Estado_Vendedor'] ?? null) ?? 'Activo',
                ]
            );
            $vendedoresByNick[mb_strtoupper($nick)] = $vendedor;
        }

        // 2. Clientes
        $clientesByCodigo = [];
        foreach ($data['clientes'] ?? [] as $row) {
            $codigo = trim((string) ($row['Cliente_ID'] ?? ''));
            if ($codigo === '') {
                continue;
            }

            $vNick = mb_strtoupper(trim((string) ($row['Vendedor_Habitual'] ?? '')));
            $vendedorId = $vendedoresByNick[$vNick]->id ?? null;

            $cliente = Cliente::updateOrCreate(
                ['codigo' => $codigo],
                [
                    'apellido' => $this->clean($row['Apellido'] ?? null) ?? '',
                    'nombre' => $this->clean($row['Nombre'] ?? null) ?? '',
                    'dni_cuit' => $this->clean($row['DNI_CUIT (Completar)'] ?? null),
                    'telefono_principal' => $this->clean($row['Telefono_Principal'] ?? null),
                    'telefono_alternativo' => $this->clean($row['Telefono_Alternativo'] ?? null),
                    'email' => $this->clean($row['Email (Completar)'] ?? null),
                    'whatsapp_opt_in' => true,
                    'vendedor_habitual_id' => $vendedorId,
                ]
            );
            $clientesByCodigo[$codigo] = $cliente;
        }

        // 3. Pólizas
        foreach ($data['polizas'] ?? [] as $row) {
            $codigo = trim((string) ($row['ID_Registro'] ?? ''));
            $clienteCodigo = trim((string) ($row['Cliente_ID'] ?? ''));
            if ($codigo === '' || ! isset($clientesByCodigo[$clienteCodigo])) {
                continue;
            }

            $vNick = mb_strtoupper(trim((string) ($row['Vendedor_Nick'] ?? '')));
            $vendedorId = $vendedoresByNick[$vNick]->id ?? null;

            $saldoRaw = $row['Saldo'] ?? null;
            $saldo = (is_numeric($saldoRaw) && $saldoRaw !== '') ? (float) $saldoRaw : null;

            $obs = $this->clean($row['Datos_A_Completar_Revisar'] ?? null);
            // Keep only non-auto notes like "Nota origen: VER" if present
            $notaManual = null;
            if ($obs && str_contains($obs, 'Nota origen:')) {
                $notaManual = $obs;
            }

            Poliza::updateOrCreate(
                ['codigo' => $codigo],
                [
                    'cliente_id' => $clientesByCodigo[$clienteCodigo]->id,
                    'vendedor_id' => $vendedorId,
                    'archivo_origen' => $this->clean($row['Archivo_Origen'] ?? null) ?? 'CARGA_MANUAL',
                    'fecha_emision' => $this->cleanDate($row['Fecha_Emision'] ?? null),
                    'ramo' => $this->clean($row['Ramo'] ?? null),
                    'nro_poliza' => $this->clean($row['Nro_Poliza'] ?? null),
                    'vigencia_desde' => $this->cleanDate($row['Vigencia_Desde'] ?? null),
                    'vigencia_hasta' => $this->cleanDate($row['Vigencia_Hasta'] ?? null),
                    'saldo' => $saldo,
                    'estado_origen' => $this->clean($row['Estado_Origen'] ?? null) ?? 'Vigente',
                    'patente_vehiculo' => $this->clean($row['Patente_Vehiculo (Completar)'] ?? null),
                    'compania_aseguradora' => $this->clean($row['Compania_Aseguradora (Completar)'] ?? null),
                    'modalidad_pago' => $this->clean($row['Modalidad_Pago (Completar)'] ?? null),
                    'observaciones' => $notaManual,
                ]
            );
        }
    }

    private function clean(mixed $val): ?string
    {
        if ($val === null) {
            return null;
        }
        $str = trim((string) $val);
        if ($str === '' || in_array(mb_strtoupper($str), ['FALTA', 'NONE', 'SIN RAMO', 'SIN NÚMERO'], true)) {
            return null;
        }

        return $str;
    }

    private function cleanDate(mixed $val): ?string
    {
        $str = $this->clean($val);
        if (! $str) {
            return null;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $str)) {
            return $str;
        }

        return null;
    }
}
