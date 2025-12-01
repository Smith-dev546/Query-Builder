<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Pedido;
use Illuminate\Support\Facades\DB;

class ConsultasController extends Controller
{
    /**
     * CONSULTA 1: Insertar datos de prueba
     * Inserta al menos 5 registros en las tablas de usuarios y pedidos
     */
    /**
     * CONSULTA 1: Insertar datos de prueba CON LIMPIEZA PREVIA
     */
    public function insertarDatosPrueba()
    {
        try {
            // 1. LIMPIAR TABLAS EXISTENTES
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Pedido::truncate();
            Usuario::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            // 2. INSERTAR USUARIOS
            $usuarios = [
                ['nombre' => 'Roberto García', 'email' => 'roberto@email.com'],
                ['nombre' => 'María López', 'email' => 'maria@email.com'],
                ['nombre' => 'Carlos Rodríguez', 'email' => 'carlos@email.com'],
                ['nombre' => 'Ana Martínez', 'email' => 'ana@email.com'],
                ['nombre' => 'Ricardo Silva', 'email' => 'ricardo@email.com'],
                ['nombre' => 'Laura Fernández', 'email' => 'laura@email.com'],
            ];

            foreach ($usuarios as $usuarioData) {
                Usuario::create($usuarioData);
            }

            // 3. INSERTAR PEDIDOS
            $pedidos = [
                ['usuario_id' => 1, 'producto' => 'Laptop Gaming', 'cantidad' => 1, 'total' => 1200.00],
                ['usuario_id' => 1, 'producto' => 'Mouse Inalámbrico', 'cantidad' => 2, 'total' => 50.00],
                ['usuario_id' => 2, 'producto' => 'Tablet Android', 'cantidad' => 1, 'total' => 300.00],
                ['usuario_id' => 2, 'producto' => 'Teclado Mecánico', 'cantidad' => 1, 'total' => 80.00],
                ['usuario_id' => 3, 'producto' => 'Monitor 24"', 'cantidad' => 1, 'total' => 200.00],
                ['usuario_id' => 3, 'producto' => 'Impresora Laser', 'cantidad' => 1, 'total' => 150.00],
                ['usuario_id' => 4, 'producto' => 'Smartphone', 'cantidad' => 1, 'total' => 600.00],
                ['usuario_id' => 4, 'producto' => 'Auriculares Bluetooth', 'cantidad' => 1, 'total' => 120.00],
                ['usuario_id' => 5, 'producto' => 'Cámara DSLR', 'cantidad' => 1, 'total' => 450.00],
                ['usuario_id' => 5, 'producto' => 'Tripode Profesional', 'cantidad' => 1, 'total' => 75.00],
                ['usuario_id' => 6, 'producto' => 'Altavoz Inteligente', 'cantidad' => 1, 'total' => 90.00],
                ['usuario_id' => 6, 'producto' => 'Micrófono USB', 'cantidad' => 1, 'total' => 110.00],
            ];

            foreach ($pedidos as $pedidoData) {
                Pedido::create($pedidoData);
            }

            return response()->json([
                'success' => true,
                'message' => 'Datos de prueba insertados correctamente',
                'data' => [
                    'usuarios_insertados' => 6,
                    'pedidos_insertados' => 12
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al insertar datos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * CONSULTA 2: Recupera todos los pedidos asociados al usuario con ID 2
     * usando ORM Eloquent
     */
    public function pedidosUsuario2()
    {
        $pedidos = Pedido::where('usuario_id', 2)->get();
        
        return response()->json([
            'consulta' => 'Pedidos del usuario con ID 2',
            'resultados' => $pedidos
        ]);
    }

    /**
     * CONSULTA 3: Obtén la información detallada de los pedidos, 
     * incluyendo el nombre y correo electrónico de los usuarios
     * usando ORM Eloquent con relaciones
     */
    public function pedidosConUsuarios()
    {
        $pedidos = Pedido::with('usuario')->get();
        
        return response()->json([
            'consulta' => 'Pedidos con información de usuarios',
            'resultados' => $pedidos
        ]);
    }

    /**
     * CONSULTA 4: Recupera todos los pedidos cuyo total esté en el rango de $100 a $250
     * usando ORM Eloquent
     */
    public function pedidosRango100a250()
    {
        $pedidos = Pedido::whereBetween('total', [100, 250])->get();
        
        return response()->json([
            'consulta' => 'Pedidos con total entre $100 y $250',
            'resultados' => $pedidos
        ]);
    }

    /**
     * CONSULTA 5: Encuentra todos los usuarios cuyos nombres comiencen con la letra "R"
     * usando ORM Eloquent
     */
    public function usuariosNombreEmpiezaConR()
    {
        $usuarios = Usuario::where('nombre', 'LIKE', 'R%')->get();
        
        return response()->json([
            'consulta' => 'Usuarios cuyo nombre empieza con R',
            'resultados' => $usuarios
        ]);
    }

    /**
     * CONSULTA 6: Calcula el total de registros en la tabla de pedidos para el usuario con ID 5
     * usando ORM Eloquent
     */
    public function totalPedidosUsuario5()
    {
        $total = Pedido::where('usuario_id', 5)->count();
        
        return response()->json([
            'consulta' => 'Total de pedidos del usuario con ID 5',
            'total_pedidos' => $total
        ]);
    }

    /**
     * CONSULTA 7: Recupera todos los pedidos junto con la información de los usuarios, 
     * ordenándolos de forma descendente según el total del pedido
     * usando ORM Eloquent con relaciones
     */
    public function pedidosConUsuariosOrdenados()
    {
        $pedidos = Pedido::with('usuario')
            ->orderBy('total', 'desc')
            ->get();
        
        return response()->json([
            'consulta' => 'Pedidos con usuarios ordenados por total descendente',
            'resultados' => $pedidos
        ]);
    }

    /**
     * CONSULTA 8: Obtén la suma total del campo "total" en la tabla de pedidos
     * usando ORM Eloquent
     */
    public function sumaTotalPedidos()
    {
        $sumaTotal = Pedido::sum('total');
        
        return response()->json([
            'consulta' => 'Suma total de todos los pedidos',
            'suma_total' => $sumaTotal
        ]);
    }

    /**
     * CONSULTA 9: Encuentra el pedido más económico, junto con el nombre del usuario asociado
     * usando Query Builder con join
     */
    public function pedidoMasEconomico()
    {
        $pedidoEconomico = DB::table('pedidos')
            ->join('usuarios', 'pedidos.usuario_id', '=', 'usuarios.id')
            ->select('pedidos.*', 'usuarios.nombre as usuario_nombre')
            ->orderBy('pedidos.total', 'asc')
            ->first();
        
        return response()->json([
            'consulta' => 'Pedido más económico con nombre de usuario',
            'resultado' => $pedidoEconomico
        ]);
    }

    /**
     * CONSULTA 10: Obtén el producto, la cantidad y el total de cada pedido, agrupándolos por usuario
     * usando Query Builder
     */
    public function pedidosAgrupadosPorUsuario()
    {
        $pedidosAgrupados = DB::table('pedidos')
            ->join('usuarios', 'pedidos.usuario_id', '=', 'usuarios.id')
            ->select('usuarios.nombre', 'pedidos.producto', 'pedidos.cantidad', 'pedidos.total')
            ->orderBy('usuarios.nombre')
            ->get()
            ->groupBy('nombre');
        
        return response()->json([
            'consulta' => 'Pedidos agrupados por usuario',
            'resultados' => $pedidosAgrupados
        ]);
    }

    /**
     * MÉTODO EXTRA: Probar todas las consultas en una sola llamada
     */
    public function probarTodasConsultas()
    {
        $resultados = [];
        
        // Ejecutar cada consulta y guardar resultados
        $resultados['insertar_datos'] = $this->insertarDatosPrueba()->getData();
        $resultados['pedidos_usuario_2'] = $this->pedidosUsuario2()->getData();
        $resultados['pedidos_con_usuarios'] = $this->pedidosConUsuarios()->getData();
        $resultados['pedidos_rango_100_250'] = $this->pedidosRango100a250()->getData();
        $resultados['usuarios_nombre_R'] = $this->usuariosNombreEmpiezaConR()->getData();
        $resultados['total_pedidos_usuario_5'] = $this->totalPedidosUsuario5()->getData();
        $resultados['pedidos_ordenados_desc'] = $this->pedidosConUsuariosOrdenados()->getData();
        $resultados['suma_total_pedidos'] = $this->sumaTotalPedidos()->getData();
        $resultados['pedido_mas_economico'] = $this->pedidoMasEconomico()->getData();
        $resultados['pedidos_agrupados_usuario'] = $this->pedidosAgrupadosPorUsuario()->getData();
        
        return response()->json($resultados);
    }
}