<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Restaurante Laravel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f5f0;
            min-height: 100vh;
        }

        /* HEADER */
        header {
            background: linear-gradient(135deg, #e67e22, #d35400);
            color: white;
            padding: 24px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        header h1 { font-size: 28px; font-weight: 700; }
        header p  { font-size: 14px; opacity: 0.85; margin-top: 4px; }
        .badge {
            background: rgba(255,255,255,0.2);
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        /* STATS BAR */
        .stats {
            background: white;
            padding: 16px 40px;
            display: flex;
            gap: 32px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            color: #666;
        }
        .stats span { font-weight: 700; color: #e67e22; }

        /* MAIN CONTENT */
        main { padding: 32px 40px; }

        /* CATEGORY FILTER */
        .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }
        .filter-btn {
            padding: 8px 20px;
            border: 2px solid #e67e22;
            border-radius: 20px;
            background: white;
            color: #e67e22;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .filter-btn:hover, .filter-btn.active {
            background: #e67e22;
            color: white;
        }

        /* GRID */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }

        /* CARD */
        .card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.14);
        }
        .card.agotado { opacity: 0.65; }

        .card-emoji {
            background: linear-gradient(135deg, #ffecd2, #fcb69f);
            font-size: 64px;
            text-align: center;
            padding: 28px 0 20px;
        }

        .card-body { padding: 18px 20px 20px; }
        .card-body h3 { font-size: 18px; font-weight: 700; color: #1a1a1a; margin-bottom: 6px; }
        .card-body p  { font-size: 13px; color: #888; line-height: 1.5; margin-bottom: 14px; min-height: 40px; }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .precio { font-size: 22px; font-weight: 800; color: #e67e22; }
        .precio span { font-size: 13px; font-weight: 400; color: #aaa; }

        .tag {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .tag-disponible { background: #d4edda; color: #155724; }
        .tag-agotado    { background: #f8d7da; color: #721c24; }
        .tag-categoria  { background: #e8f4fd; color: #0c5460; margin-bottom: 10px; display: inline-block; }

        .tiempo {
            font-size: 12px;
            color: #aaa;
            margin-top: 8px;
        }
        .tiempo::before { content: "⏱ "; }

        /* AGOTADO RIBBON */
        .ribbon {
            position: absolute;
            top: 14px; right: -8px;
            background: #dc3545;
            color: white;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 14px;
            border-radius: 3px 0 0 3px;
        }
        .ribbon::after {
            content: '';
            position: absolute;
            right: 0; bottom: -8px;
            border-width: 8px 8px 0 0;
            border-style: solid;
            border-color: #8b0000 transparent transparent transparent;
        }

        /* EMPTY STATE */
        .empty {
            text-align: center;
            padding: 80px 20px;
            color: #aaa;
            grid-column: 1/-1;
        }
        .empty div { font-size: 64px; margin-bottom: 16px; }

        /* FOOTER */
        footer {
            background: #1a1a1a;
            color: #888;
            text-align: center;
            padding: 20px;
            font-size: 13px;
            margin-top: 40px;
        }
        footer a { color: #e67e22; text-decoration: none; }
    </style>
</head>
<body>

<header>
    <div>
        <h1>🍽️ Restaurante Laravel</h1>
        <p>Menu del dia - API REST CRUD con Laravel 11</p>
    </div>
    <div class="badge">{{ $total }} platillos</div>
</header>

<div class="stats">
    <div>Total: <span>{{ $total }}</span> platillos</div>
    <div>Disponibles: <span>{{ $disponibles }}</span></div>
    <div>Categorias: <span>{{ $categorias->count() }}</span></div>
    <div>API: <span><a href="/api/platillos" style="color:#e67e22;">/api/platillos</a></span></div>
</div>

<main>
    {{-- FILTROS POR CATEGORIA --}}
    <div class="filters">
        <button class="filter-btn active" onclick="filtrar('todos', this)">Todos</button>
        @foreach($categorias as $cat)
            <button class="filter-btn" onclick="filtrar('{{ $cat }}', this)">{{ $cat }}</button>
        @endforeach
    </div>

    {{-- GRID DE CARDS --}}
    <div class="grid" id="grid">
        @forelse($platillos as $platillo)
        <div class="card {{ !$platillo->disponible ? 'agotado' : '' }}"
             data-categoria="{{ $platillo->categoria }}">

            @if(!$platillo->disponible)
                <div class="ribbon">AGOTADO</div>
            @endif

            <div class="card-emoji">
                @php
                    $emojis = [
                        'Entradas'      => '🥗',
                        'Platos fuertes'=> '🌮',
                        'Postres'       => '🍮',
                        'Bebidas'       => '🥤',
                        'Sopas'         => '🍲',
                        'Desayunos'     => '🍳',
                    ];
                    echo $emojis[$platillo->categoria] ?? '🍽️';
                @endphp
            </div>

            <div class="card-body">
                <div class="tag tag-categoria">{{ $platillo->categoria }}</div>
                <h3>{{ $platillo->nombre }}</h3>
                <p>{{ $platillo->descripcion ?? 'Sin descripcion disponible.' }}</p>

                <div class="card-footer">
                    <div class="precio">
                        ${{ number_format($platillo->precio, 2) }}
                        <span>MXN</span>
                    </div>
                    <div class="tag {{ $platillo->disponible ? 'tag-disponible' : 'tag-agotado' }}">
                        {{ $platillo->disponible ? 'Disponible' : 'Agotado' }}
                    </div>
                </div>

                <div class="tiempo">{{ $platillo->tiempo_preparacion }} min de preparacion</div>
            </div>
        </div>
        @empty
        <div class="empty">
            <div>🍽️</div>
            <p>No hay platillos registrados aun.</p>
            <p>Usa la API para agregar platillos: POST /api/platillos</p>
        </div>
        @endforelse
    </div>
</main>

<footer>
    Desarrollado con <strong>Laravel 11</strong> &nbsp;|&nbsp;
    API: <a href="/api/platillos">/api/platillos</a> &nbsp;|&nbsp;
    Repositorio: <a href="https://github.com/holaa998/crud_comida" target="_blank">github.com/holaa998/crud_comida</a>
</footer>

<script>
function filtrar(categoria, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    document.querySelectorAll('.card').forEach(card => {
        if (categoria === 'todos' || card.dataset.categoria === categoria) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

</body>
</html>
