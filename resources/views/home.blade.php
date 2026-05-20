<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>School Notify</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar" aria-label="Navegación principal">
            <a class="brand" href="/">
                <span class="brand__mark">SN</span>
                <span>
                    <strong>School Notify</strong>
                    <small>Colegio Norte</small>
                </span>
            </a>

            <nav class="nav-list">
                <a class="nav-link is-active" href="#recados">
                    <span class="nav-icon">⌂</span>
                    Inicio
                </a>
                <a class="nav-link" href="#firma">
                    <span class="nav-icon">✓</span>
                    Firmas
                </a>
                <a class="nav-link" href="#canales">
                    <span class="nav-icon">◐</span>
                    Canales
                </a>
                <a class="nav-link" href="#segmentos">
                    <span class="nav-icon">◎</span>
                    Segmentos
                </a>
            </nav>

            <section class="sidebar-card">
                <span class="eyebrow">Estado general</span>
                <strong>Recados al día</strong>
                <p>La operación escolar se mantiene visible sin cargar a las familias con avisos innecesarios.</p>
            </section>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <span class="eyebrow">Miércoles 20 de mayo</span>
                    <h1>Centro familiar de notificaciones</h1>
                </div>
                <div class="topbar__actions">
                    <button class="icon-button" type="button" aria-label="Buscar" data-action="search">⌕</button>
                    <button class="icon-button" type="button" aria-label="Preferencias" data-action="preferences">⚙</button>
                    <span class="user-avatar">AR</span>
                </div>
            </header>

            <section class="hero-panel">
                <div class="hero-copy">
                    <span class="status status--success">Conectado a Colegio Norte</span>
                    <h2>Recados claros, firmados a tiempo.</h2>
                    <p>Los padres reciben avisos por alumno, firman digitalmente cuando hace falta y controlan qué canales quieren escuchar.</p>
                    <div class="hero-actions">
                        <a class="button button--primary" href="#firma">Revisar pendientes</a>
                        <a class="button button--secondary" href="#canales">Administrar canales</a>
                    </div>
                </div>

                <div class="quick-compose" aria-label="Resumen escolar">
                    <div class="quick-compose__head">
                        <span class="eyebrow">Operación escolar</span>
                        <strong>Salida al museo</strong>
                    </div>
                    <div class="progress-card">
                        <span>Acuses firmados</span>
                        <strong>72%</strong>
                        <div class="progress"><span style="width: 72%"></span></div>
                    </div>
                    <button class="button button--primary" type="button" data-action="reminder">Enviar recordatorio</button>
                </div>
            </section>

            <section class="content-grid">
                <div class="family-column">
                    <section class="section-panel" id="recados">
                        <div class="section-title">
                            <div>
                                <span class="eyebrow">Familia Rivera</span>
                                <h2>Recados por alumno</h2>
                            </div>
                            <div class="child-switcher" aria-label="Selector de alumnos">
                                @foreach ($children as $child)
                                    <button class="child-pill {{ $child['active'] ? 'is-active' : '' }}" type="button" data-child="{{ $child['name'] }}">
                                        <strong>{{ $child['name'] }}</strong>
                                        <span>{{ $child['grade'] }} · {{ $child['pending'] }} pendientes</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="notice-list">
                            @foreach ($notices as $notice)
                                <article class="notice-card notice-card--{{ $notice['tone'] }}" id="{{ $notice['requires_signature'] ? 'firma' : '' }}">
                                    <div class="notice-card__top">
                                        <span class="status status--{{ $notice['tone'] }}">{{ $notice['type'] }}</span>
                                        <span class="notice-card__meta">{{ $notice['meta'] }}</span>
                                    </div>
                                    <h3>{{ $notice['title'] }}</h3>
                                    <p>{{ $notice['body'] }}</p>

                                    @if ($notice['requires_signature'])
                                        <div class="signature-box">
                                            <span>Firma digital pendiente</span>
                                            <strong>Ana Rivera · Tutor: Mariana Baltazar</strong>
                                        </div>
                                    @endif

                                    <div class="notice-card__actions">
                                        <button
                                            class="button {{ $notice['requires_signature'] ? 'button--primary' : 'button--secondary' }}"
                                            type="button"
                                            data-action="{{ $notice['requires_signature'] ? 'sign' : ($notice['action'] === 'Silenciar canal' ? 'mute' : 'read') }}"
                                            data-notice="{{ $notice['title'] }}"
                                        >
                                            {{ $notice['action'] }}
                                        </button>
                                        <button class="icon-button" type="button" aria-label="Más opciones" data-action="more" data-notice="{{ $notice['title'] }}">⋯</button>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                </div>

                <aside class="ops-column">
                    <section class="section-panel">
                        <div class="section-title section-title--compact">
                            <div>
                                <span class="eyebrow">Dirección escolar</span>
                                <h2>Indicadores</h2>
                            </div>
                        </div>
                        <div class="insight-grid">
                            @foreach ($schoolInsights as $insight)
                                <article class="insight-card insight-card--{{ $insight['tone'] }}">
                                    <span>{{ $insight['label'] }}</span>
                                    <strong>{{ $insight['value'] }}</strong>
                                </article>
                            @endforeach
                        </div>
                    </section>

                    <section class="section-panel" id="segmentos">
                        <div class="section-title section-title--compact">
                            <div>
                                <span class="eyebrow">Segmentación</span>
                                <h2>Audiencias rápidas</h2>
                            </div>
                        </div>
                        <div class="segment-list">
                            @foreach ($segments as $segment)
                                <button class="segment-row" type="button" data-segment="{{ $segment['name'] }}">
                                    <span>{{ $segment['name'] }}</span>
                                    <strong>{{ $segment['count'] }}</strong>
                                </button>
                            @endforeach
                        </div>
                    </section>

                    <section class="section-panel" id="canales">
                        <div class="section-title section-title--compact">
                            <div>
                                <span class="eyebrow">Preferencias</span>
                                <h2>Canales activos</h2>
                            </div>
                        </div>
                        <div class="channel-list">
                            <label class="channel-toggle">
                                <span>
                                    <strong>Avisos urgentes</strong>
                                    <small>No se pueden silenciar</small>
                                </span>
                                <input type="checkbox" checked disabled data-channel="Avisos urgentes">
                            </label>
                            <label class="channel-toggle">
                                <span>
                                    <strong>Talleres</strong>
                                    <small>Pagos, materiales y horarios</small>
                                </span>
                                <input type="checkbox" checked data-channel="Talleres">
                            </label>
                            <label class="channel-toggle">
                                <span>
                                    <strong>Cafetería</strong>
                                    <small>Menús y avisos semanales</small>
                                </span>
                                <input type="checkbox" data-channel="Cafetería">
                            </label>
                        </div>
                    </section>
                </aside>
            </section>
        </main>
    </div>
</body>
</html>
