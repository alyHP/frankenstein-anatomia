<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería Anatómica - El Corpus Vitae</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-content">
            <h1 class="main-title">⚡ EL CORPUS VITAE ⚡</h1>
            <p class="subtitle">Galería Anatómica: La Belleza de la Máquina Humana</p>
        </div>
    </header>

    <nav class="navigation">
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="sistema-circulatorio.php">Sistema Circulatorio</a></li>
            <li><a href="sistema-nervioso.php">Sistema Nervioso</a></li>
            <li><a href="sistema-muscular.php">Sistema Muscular</a></li>
            <li><a href="reanimacion.php">Reanimación</a></li>
            <li><a href="galeria.php" class="active">Galería Anatómica</a></li>
        </ul>
    </nav>

    <main class="container">
        <section class="system-hero gallery-hero">
            <h2>🎨 Galería Anatómica</h2>
            <p class="hero-quote">"En la perfección del cuerpo humano encuentro la mayor obra de arte jamás creada. Cada vena es un pincelada, cada músculo una escultura, cada órgano una sinfonía de función y forma."</p>
        </section>

        <section class="content-box">
            <h3>🫀 El Sistema Circulatorio en Detalle</h3>
            
            <div class="gallery-grid">
                <div class="gallery-item">
                    <div class="anatomy-illustration">
                        <svg viewBox="0 0 300 400" xmlns="http://www.w3.org/2000/svg">
                            <!-- Corazón con venas y arterias -->
                            <defs>
                                <radialGradient id="heartGradient">
                                    <stop offset="0%" style="stop-color:#DC143C"/>
                                    <stop offset="100%" style="stop-color:#8B0000"/>
                                </radialGradient>
                                <linearGradient id="veinGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                                    <stop offset="0%" style="stop-color:#4169E1"/>
                                    <stop offset="100%" style="stop-color:#000080"/>
                                </linearGradient>
                            </defs>
                            
                            <!-- Venas principales -->
                            <path d="M 150,50 Q 130,100 140,150" stroke="url(#veinGrad)" stroke-width="8" fill="none"/>
                            <path d="M 150,50 Q 170,100 160,150" stroke="url(#veinGrad)" stroke-width="8" fill="none"/>
                            
                            <!-- Corazón central -->
                            <path d="M 150,160 L 100,210 Q 80,230 80,260 Q 80,290 100,305 Q 120,320 140,315 Q 145,313 150,320 Q 155,313 160,315 Q 180,320 200,305 Q 220,290 220,260 Q 220,230 200,210 Z" 
                                  fill="url(#heartGradient)" stroke="#4B0000" stroke-width="2"/>
                            
                            <!-- Aorta -->
                            <path d="M 150,320 L 150,380" stroke="#DC143C" stroke-width="12" fill="none"/>
                            
                            <!-- Arterias ramificadas -->
                            <path d="M 150,340 Q 120,350 100,370" stroke="#DC143C" stroke-width="6" fill="none"/>
                            <path d="M 150,340 Q 180,350 200,370" stroke="#DC143C" stroke-width="6" fill="none"/>
                            
                            <!-- Capilares representados -->
                            <circle cx="90" cy="380" r="3" fill="#DC143C"/>
                            <circle cx="100" cy="385" r="2" fill="#DC143C"/>
                            <circle cx="95" cy="390" r="2" fill="#DC143C"/>
                            <circle cx="210" cy="380" r="3" fill="#DC143C"/>
                            <circle cx="200" cy="385" r="2" fill="#DC143C"/>
                            <circle cx="205" cy="390" r="2" fill="#DC143C"/>
                            
                            <!-- Etiquetas -->
                            <text x="150" y="40" text-anchor="middle" fill="#4169E1" font-size="12" font-weight="bold">Venas</text>
                            <text x="30" y="260" text-anchor="middle" fill="white" font-size="10">Aurícula</text>
                            <text x="270" y="260" text-anchor="middle" fill="white" font-size="10">Ventrículo</text>
                            <text x="220" y="350" text-anchor="start" fill="#DC143C" font-size="12" font-weight="bold">Aorta</text>
                        </svg>
                    </div>
                    <div class="gallery-caption">
                        <h4>El Corazón y Vasos Principales</h4>
                        <p>El corazón bombea sangre a través de 100,000 km de vasos. Las arterias (rojas) llevan sangre oxigenada; las venas (azules) retornan sangre al corazón.</p>
                    </div>
                </div>
                
                <div class="gallery-item">
                    <div class="anatomy-illustration">
                        <svg viewBox="0 0 300 400" xmlns="http://www.w3.org/2000/svg">
                            <!-- Red capilar -->
                            <defs>
                                <pattern id="capillaryPattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                                    <circle cx="10" cy="10" r="1" fill="#DC143C" opacity="0.6"/>
                                    <circle cx="15" cy="5" r="0.5" fill="#DC143C" opacity="0.4"/>
                                    <circle cx="5" cy="15" r="0.5" fill="#DC143C" opacity="0.4"/>
                                </pattern>
                            </defs>
                            
                            <!-- Tejido con capilares -->
                            <rect x="50" y="50" width="200" height="300" fill="url(#capillaryPattern)"/>
                            
                            <!-- Arteriola entrante -->
                            <path d="M 20,200 L 50,200" stroke="#DC143C" stroke-width="6" fill="none"/>
                            <circle cx="50" cy="200" r="4" fill="#DC143C"/>
                            
                            <!-- Red capilar detallada -->
                            <g opacity="0.8">
                                <path d="M 50,200 Q 80,180 110,200 Q 140,220 170,200 Q 200,180 230,200" stroke="#DC143C" stroke-width="1.5" fill="none"/>
                                <path d="M 50,200 Q 80,220 110,200 Q 140,180 170,200 Q 200,220 230,200" stroke="#DC143C" stroke-width="1.5" fill="none"/>
                                <path d="M 70,160 Q 100,170 130,160 Q 160,150 190,160" stroke="#DC143C" stroke-width="1" fill="none"/>
                                <path d="M 70,240 Q 100,230 130,240 Q 160,250 190,240" stroke="#DC143C" stroke-width="1" fill="none"/>
                            </g>
                            
                            <!-- Vénula saliente -->
                            <circle cx="250" cy="200" r="4" fill="#4169E1"/>
                            <path d="M 250,200 L 280,200" stroke="#4169E1" stroke-width="6" fill="none"/>
                            
                            <!-- Intercambio -->
                            <circle cx="150" cy="200" r="25" fill="none" stroke="yellow" stroke-width="2" stroke-dasharray="5,5"/>
                            <text x="150" y="150" text-anchor="middle" fill="yellow" font-size="11">O₂ →</text>
                            <text x="150" y="165" text-anchor="middle" fill="yellow" font-size="11">← CO₂</text>
                            
                            <!-- Etiquetas -->
                            <text x="150" y="30" text-anchor="middle" fill="white" font-size="14" font-weight="bold">Red Capilar</text>
                            <text x="35" y="220" text-anchor="end" fill="#DC143C" font-size="10">Arteriola</text>
                            <text x="265" y="220" text-anchor="start" fill="#4169E1" font-size="10">Vénula</text>
                        </svg>
                    </div>
                    <div class="gallery-caption">
                        <h4>La Red Capilar Microscópica</h4>
                        <p>40 mil millones de capilares forman una red tan densa que ninguna célula está a más de 0.1 mm de un vaso sanguíneo. Aquí ocurre el intercambio vital de oxígeno y nutrientes.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="content-box dark">
            <h3>🧠 El Sistema Nervioso Ilustrado</h3>
            
            <div class="gallery-grid">
                <div class="gallery-item">
                    <div class="anatomy-illustration">
                        <svg viewBox="0 0 300 450" xmlns="http://www.w3.org/2000/svg">
                            <!-- Cerebro -->
                            <ellipse cx="150" cy="80" rx="70" ry="50" fill="#FFA07A" stroke="#8B4513" stroke-width="2"/>
                            
                            <!-- Hemisferios -->
                            <path d="M 150,30 Q 150,80 150,130" stroke="#8B4513" stroke-width="2" fill="none"/>
                            
                            <!-- Circunvoluciones -->
                            <path d="M 100,60 Q 110,55 120,60 Q 130,65 140,60" stroke="#8B4513" stroke-width="1.5" fill="none"/>
                            <path d="M 160,60 Q 170,65 180,60 Q 190,55 200,60" stroke="#8B4513" stroke-width="1.5" fill="none"/>
                            <path d="M 95,90 Q 105,85 115,90 Q 125,95 135,90" stroke="#8B4513" stroke-width="1.5" fill="none"/>
                            <path d="M 165,90 Q 175,95 185,90 Q 195,85 205,90" stroke="#8B4513" stroke-width="1.5" fill="none"/>
                            
                            <!-- Cerebelo -->
                            <ellipse cx="150" cy="140" rx="35" ry="25" fill="#CD853F" stroke="#8B4513" stroke-width="2"/>
                            <path d="M 125,140 Q 135,135 145,140 Q 155,145 165,140 Q 175,135 185,140" stroke="#8B4513" stroke-width="1" fill="none"/>
                            
                            <!-- Tronco encefálico -->
                            <rect x="140" y="160" width="20" height="40" fill="#D2691E" stroke="#8B4513" stroke-width="2" rx="5"/>
                            
                            <!-- Médula espinal -->
                            <path d="M 150,200 L 150,420" stroke="#FFD700" stroke-width="10" fill="none"/>
                            
                            <!-- Segmentos vertebrales -->
                            <line x1="145" y1="220" x2="155" y2="220" stroke="#8B4513" stroke-width="1"/>
                            <line x1="145" y1="250" x2="155" y2="250" stroke="#8B4513" stroke-width="1"/>
                            <line x1="145" y1="280" x2="155" y2="280" stroke="#8B4513" stroke-width="1"/>
                            <line x1="145" y1="310" x2="155" y2="310" stroke="#8B4513" stroke-width="1"/>
                            <line x1="145" y1="340" x2="155" y2="340" stroke="#8B4513" stroke-width="1"/>
                            <line x1="145" y1="370" x2="155" y2="370" stroke="#8B4513" stroke-width="1"/>
                            <line x1="145" y1="400" x2="155" y2="400" stroke="#8B4513" stroke-width="1"/>
                            
                            <!-- Nervios periféricos -->
                            <g stroke="#FFD700" stroke-width="2" fill="none">
                                <path d="M 150,230 Q 120,240 90,260"/>
                                <path d="M 150,230 Q 180,240 210,260"/>
                                <path d="M 150,270 Q 110,280 70,300"/>
                                <path d="M 150,270 Q 190,280 230,300"/>
                                <path d="M 150,320 Q 120,340 90,360"/>
                                <path d="M 150,320 Q 180,340 210,360"/>
                                <path d="M 150,380 Q 110,400 70,420"/>
                                <path d="M 150,380 Q 190,400 230,420"/>
                            </g>
                            
                            <!-- Etiquetas -->
                            <text x="150" y="20" text-anchor="middle" fill="white" font-size="12" font-weight="bold">Cerebro</text>
                            <text x="200" y="145" text-anchor="start" fill="white" font-size="10">Cerebelo</text>
                            <text x="170" y="180" text-anchor="start" fill="white" font-size="10">Tronco</text>
                            <text x="160" y="310" text-anchor="start" fill="white" font-size="10">Médula</text>
                            <text x="50" y="280" text-anchor="middle" fill="#FFD700" font-size="9">Nervios</text>
                        </svg>
                    </div>
                    <div class="gallery-caption">
                        <h4>Sistema Nervioso Central</h4>
                        <p>El cerebro (86 mil millones de neuronas), cerebelo (69 mil millones), y médula espinal forman el centro de comando. Los nervios periféricos se extienden a cada rincón del cuerpo.</p>
                    </div>
                </div>
                
                <div class="gallery-item">
                    <div class="anatomy-illustration">
                        <svg viewBox="0 0 350 300" xmlns="http://www.w3.org/2000/svg">
                            <!-- Sinapsis detallada -->
                            <!-- Neurona presináptica -->
                            <ellipse cx="80" cy="150" rx="40" ry="35" fill="#8B4513" stroke="#FFD700" stroke-width="2"/>
                            <circle cx="80" cy="150" r="15" fill="#4B0082" opacity="0.7"/>
                            
                            <!-- Axón -->
                            <rect x="120" y="145" width="80" height="10" fill="#00CED1" rx="5"/>
                            
                            <!-- Botón terminal -->
                            <circle cx="210" cy="150" r="18" fill="#DC143C" opacity="0.8"/>
                            
                            <!-- Hendidura sináptica (ampliada) -->
                            <rect x="228" y="100" width="44" height="100" fill="#000033" opacity="0.3"/>
                            <text x="250" y="95" text-anchor="middle" fill="#FFD700" font-size="9">Hendidura</text>
                            <text x="250" y="210" text-anchor="middle" fill="#FFD700" font-size="9">20-40 nm</text>
                            
                            <!-- Neurotransmisores -->
                            <g id="neurotransmitters">
                                <circle cx="235" cy="130" r="3" fill="#00FF00"/>
                                <circle cx="245" cy="140" r="3" fill="#00FF00"/>
                                <circle cx="255" cy="135" r="3" fill="#00FF00"/>
                                <circle cx="240" cy="155" r="3" fill="#00FF00"/>
                                <circle cx="250" cy="165" r="3" fill="#00FF00"/>
                                <circle cx="260" cy="160" r="3" fill="#00FF00"/>
                                <circle cx="235" cy="175" r="3" fill="#00FF00"/>
                            </g>
                            
                            <!-- Vesículas sinápticas -->
                            <circle cx="205" cy="135" r="5" fill="#00FF00" opacity="0.6"/>
                            <circle cx="212" cy="145" r="5" fill="#00FF00" opacity="0.6"/>
                            <circle cx="205" cy="155" r="5" fill="#00FF00" opacity="0.6"/>
                            <circle cx="215" cy="165" r="5" fill="#00FF00" opacity="0.6"/>
                            
                            <!-- Neurona postsináptica -->
                            <ellipse cx="320" cy="150" rx="40" ry="35" fill="#8B4513" stroke="#FFD700" stroke-width="2"/>
                            <circle cx="320" cy="150" r="15" fill="#4B0082" opacity="0.7"/>
                            
                            <!-- Receptores -->
                            <g stroke="#FF1493" stroke-width="2">
                                <rect x="270" y="125" width="8" height="15" fill="#FF1493" opacity="0.6"/>
                                <rect x="270" y="145" width="8" height="15" fill="#FF1493" opacity="0.6"/>
                                <rect x="270" y="165" width="8" height="15" fill="#FF1493" opacity="0.6"/>
                            </g>
                            
                            <!-- Flechas indicando dirección -->
                            <path d="M 50,150 L 40,150" stroke="#FFD700" stroke-width="2" marker-end="url(#arrowhead)"/>
                            <path d="M 340,150 L 350,150" stroke="#FFD700" stroke-width="2" marker-end="url(#arrowhead)"/>
                            
                            <defs>
                                <marker id="arrowhead" markerWidth="10" markerHeight="10" refX="5" refY="5" orient="auto">
                                    <polygon points="0 0, 10 5, 0 10" fill="#FFD700"/>
                                </marker>
                            </defs>
                            
                            <!-- Etiquetas -->
                            <text x="80" y="120" text-anchor="middle" fill="white" font-size="10">Neurona</text>
                            <text x="80" y="132" text-anchor="middle" fill="white" font-size="10">Presináptica</text>
                            <text x="160" y="135" text-anchor="middle" fill="white" font-size="9">Axón</text>
                            <text x="210" y="180" text-anchor="middle" fill="#DC143C" font-size="9">Botón</text>
                            <text x="210" y="190" text-anchor="middle" fill="#DC143C" font-size="9">Terminal</text>
                            <text x="245" y="190" text-anchor="middle" fill="#00FF00" font-size="8">Neurotransmisores</text>
                            <text x="278" y="115" text-anchor="middle" fill="#FF1493" font-size="8">Receptores</text>
                            <text x="320" y="120" text-anchor="middle" fill="white" font-size="10">Neurona</text>
                            <text x="320" y="132" text-anchor="middle" fill="white" font-size="10">Postsináptica</text>
                        </svg>
                    </div>
                    <div class="gallery-caption">
                        <h4>La Sinapsis: Comunicación Neuronal</h4>
                        <p>El impulso eléctrico llega al botón terminal, liberando neurotransmisores (verde) que cruzan la hendidura y se unen a receptores (rosa), generando un nuevo impulso. Todo en menos de 1 milisegundo.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="content-box">
            <h3>💪 El Sistema Muscular Revelado</h3>
            
            <div class="gallery-grid">
                <div class="gallery-item">
                    <div class="anatomy-illustration">
                        <svg viewBox="0 0 300 400" xmlns="http://www.w3.org/2000/svg">
                            <!-- Figura humana simplificada con músculos -->
                            <!-- Cabeza -->
                            <circle cx="150" cy="50" r="25" fill="#FFA07A" stroke="#8B4513" stroke-width="2"/>
                            
                            <!-- Cuello -->
                            <rect x="140" y="75" width="20" height="25" fill="#CD5C5C"/>
                            
                            <!-- Torso con músculos -->
                            <path d="M 100,100 L 100,220 Q 125,240 150,240 Q 175,240 200,220 L 200,100 Z" fill="#8B0000" stroke="#4B0000" stroke-width="2"/>
                            
                            <!-- Pectorales -->
                            <ellipse cx="130" cy="130" rx="20" ry="25" fill="#A52A2A" opacity="0.8"/>
                            <ellipse cx="170" cy="130" rx="20" ry="25" fill="#A52A2A" opacity="0.8"/>
                            
                            <!-- Abdominales -->
                            <rect x="135" y="160" width="30" height="15" fill="#8B0000" stroke="#4B0000" stroke-width="1"/>
                            <rect x="135" y="177" width="30" height="15" fill="#8B0000" stroke="#4B0000" stroke-width="1"/>
                            <rect x="135" y="194" width="30" height="15" fill="#8B0000" stroke="#4B0000" stroke-width="1"/>
                            <line x1="150" y1="160" x2="150" y2="209" stroke="#4B0000" stroke-width="2"/>
                            
                            <!-- Brazos -->
                            <!-- Bíceps/Tríceps izquierdo -->
                            <ellipse cx="90" cy="140" rx="12" ry="35" fill="#CD5C5C" transform="rotate(-20 90 140)"/>
                            <ellipse cx="80" cy="190" rx="10" ry="30" fill="#A52A2A" transform="rotate(-10 80 190)"/>
                            
                            <!-- Bíceps/Tríceps derecho -->
                            <ellipse cx="210" cy="140" rx="12" ry="35" fill="#CD5C5C" transform="rotate(20 210 140)"/>
                            <ellipse cx="220" cy="190" rx="10" ry="30" fill="#A52A2A" transform="rotate(10 220 190)"/>
                            
                            <!-- Piernas -->
                            <!-- Cuádriceps/Isquiotibiales izquierdo -->
                            <ellipse cx="130" cy="290" rx="18" ry="50" fill="#8B0000"/>
                            <ellipse cx="125" cy="360" rx="12" ry="40" fill="#A52A2A"/>
                            
                            <!-- Cuádriceps/Isquiotibiales derecho -->
                            <ellipse cx="170" cy="290" rx="18" ry="50" fill="#8B0000"/>
                            <ellipse cx="175" cy="360" rx="12" ry="40" fill="#A52A2A"/>
                            
                            <!-- Etiquetas -->
                            <text x="50" y="140" fill="white" font-size="9">Bíceps</text>
                            <text x="225" y="140" fill="white" font-size="9">Bíceps</text>
                            <text x="110" y="125" fill="white" font-size="9">Pectoral</text>
                            <text x="150" y="180" text-anchor="middle" fill="white" font-size="9">Abdominales</text>
                            <text x="105" y="285" fill="white" font-size="9">Cuádriceps</text>
                            <text x="180" y="285" fill="white" font-size="9">Cuádriceps</text>
                        </svg>
                    </div>
                    <div class="gallery-caption">
                        <h4>Músculos Principales del Cuerpo</h4>
                        <p>Vista frontal mostrando los grandes grupos musculares: pectorales, abdominales, bíceps y cuádriceps. 650 músculos trabajan en armonía para cada movimiento.</p>
                    </div>
                </div>
                
                <div class="gallery-item">
                    <div class="anatomy-illustration">
                        <svg viewBox="0 0 350 300" xmlns="http://www.w3.org/2000/svg">
                            <!-- Sarcómero detallado -->
                            <text x="175" y="25" text-anchor="middle" fill="white" font-size="14" font-weight="bold">Sarcómero: La Unidad Contráctil</text>
                            
                            <!-- Líneas Z -->
                            <line x1="50" y1="50" x2="50" y2="250" stroke="#FFD700" stroke-width="4"/>
                            <line x1="300" y1="50" x2="300" y2="250" stroke="#FFD700" stroke-width="4"/>
                            <text x="40" y="150" text-anchor="end" fill="#FFD700" font-size="12">Línea Z</text>
                            <text x="310" y="150" text-anchor="start" fill="#FFD700" font-size="12">Línea Z</text>
                            
                            <!-- Filamentos de actina (delgados) -->
                            <g stroke="#4169E1" stroke-width="3" fill="none">
                                <path d="M 50,80 L 175,80"/>
                                <path d="M 50,100 L 175,100"/>
                                <path d="M 50,120 L 175,120"/>
                                <path d="M 50,180 L 175,180"/>
                                <path d="M 50,200 L 175,200"/>
                                <path d="M 50,220 L 175,220"/>
                                
                                <path d="M 300,80 L 175,80"/>
                                <path d="M 300,100 L 175,100"/>
                                <path d="M 300,120 L 175,120"/>
                                <path d="M 300,180 L 175,180"/>
                                <path d="M 300,200 L 175,200"/>
                                <path d="M 300,220 L 175,220"/>
                            </g>
                            <text x="110" y="70" text-anchor="middle" fill="#4169E1" font-size="10">Actina</text>
                            
                            <!-- Filamentos de miosina (gruesos) -->
                            <g stroke="#DC143C" stroke-width="5" fill="none">
                                <line x1="120" y1="90" x2="230" y2="90"/>
                                <line x1="120" y1="110" x2="230" y2="110"/>
                                <line x1="120" y1="140" x2="230" y2="140"/>
                                <line x1="120" y1="160" x2="230" y2="160"/>
                                <line x1="120" y1="190" x2="230" y2="190"/>
                                <line x1="120" y1="210" x2="230" y2="210"/>
                            </g>
                            
                            <!-- Cabezas de miosina -->
                            <g fill="#DC143C">
                                <circle cx="130" cy="95" r="4"/>
                                <circle cx="145" cy="98" r="4"/>
                                <circle cx="160" cy="95" r="4"/>
                                <circle cx="205" cy="95" r="4"/>
                                <circle cx="220" cy="98" r="4"/>
                                
                                <circle cx="135" cy="115" r="4"/>
                                <circle cx="150" cy="112" r="4"/>
                                <circle cx="215" cy="115" r="4"/>
                            </g>
                            <text x="240" y="145" text-anchor="start" fill="#DC143C" font-size="10">Miosina</text>
                            
                            <!-- Línea M -->
                            <line x1="175" y1="130" x2="175" y2="170" stroke="white" stroke-width="2" stroke-dasharray="5,5"/>
                            <text x="175" y="275" text-anchor="middle" fill="white" font-size="10">Línea M</text>
                            
                            <!-- Zona H -->
                            <rect x="158" y="130" width="34" height="40" fill="none" stroke="yellow" stroke-width="1" stroke-dasharray="3,3"/>
                            <text x="175" y="125" text-anchor="middle" fill="yellow" font-size="9">Zona H</text>
                            
                            <!-- Medidas -->
                            <path d="M 50,260 L 300,260" stroke="white" stroke-width="1" marker-start="url(#arrowstart)" marker-end="url(#arrowend)"/>
                            <text x="175" y="285" text-anchor="middle" fill="white" font-size="11">2-3 μm (relajado)</text>
                            
                            <defs>
                                <marker id="arrowstart" markerWidth="10" markerHeight="10" refX="0" refY="5" orient="auto">
                                    <polygon points="10 0, 10 10, 0 5" fill="white"/>
                                </marker>
                                <marker id="arrowend" markerWidth="10" markerHeight="10" refX="10" refY="5" orient="auto">
                                    <polygon points="0 0, 0 10, 10 5" fill="white"/>
                                </marker>
                            </defs>
                        </svg>
                    </div>
                    <div class="gallery-caption">
                        <h4>El Sarcómero: Motor Molecular</h4>
                        <p>La unidad básica de contracción muscular. Los filamentos de miosina (rojo) se deslizan sobre la actina (azul), acortando el sarcómero y generando fuerza. Millones de estos trabajan simultáneamente.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="content-box dark">
            <h3>🦴 Tendones y Tejido Conectivo</h3>
            
            <div class="gallery-grid">
                <div class="gallery-item">
                    <div class="anatomy-illustration">
                        <svg viewBox="0 0 300 350" xmlns="http://www.w3.org/2000/svg">
                            <!-- Músculo a tendón a hueso -->
                            <text x="150" y="25" text-anchor="middle" fill="white" font-size="13" font-weight="bold">Unión Músculo-Tendón-Hueso</text>
                            
                            <!-- Músculo -->
                            <ellipse cx="150" cy="100" rx="60" ry="50" fill="#8B0000" stroke="#4B0000" stroke-width="2"/>
                            <text x="150" y="105" text-anchor="middle" fill="white" font-size="12">MÚSCULO</text>
                            
                            <!-- Transición a tendón -->
                            <path d="M 90,130 Q 90,155 100,180 L 130,280 Q 130,290 140,290" fill="#8B0000" opacity="0.7"/>
                            <path d="M 210,130 Q 210,155 200,180 L 170,280 Q 170,290 160,290" fill="#8B0000" opacity="0.7"/>
                            
                            <!-- Tendón -->
                            <rect x="140" y="150" width="20" height="140" fill="#F5DEB3" stroke="#8B4513" stroke-width="2"/>
                            
                            <!-- Fibras de colágeno -->
                            <g stroke="#8B4513" stroke-width="1" opacity="0.6">
                                <line x1="142" y1="160" x2="142" y2="280"/>
                                <line x1="146" y1="160" x2="146" y2="280"/>
                                <line x1="150" y1="160" x2="150" y2="280"/>
                                <line x1="154" y1="160" x2="154" y2="280"/>
                                <line x1="158" y1="160" x2="158" y2="280"/>
                            </g>
                            
                            <text x="170" y="220" text-anchor="start" fill="#F5DEB3" font-size="10">TENDÓN</text>
                            <text x="170" y="233" text-anchor="start" fill="#F5DEB3" font-size="8">(Colágeno)</text>
                            
                            <!-- Hueso -->
                            <rect x="100" y="290" width="100" height="50" fill="#E0E0E0" stroke="#808080" stroke-width="2"/>
                            
                            <!-- Estructura ósea -->
                            <g stroke="#808080" stroke-width="1">
                                <line x1="110" y1="295" x2="110" y2="335"/>
                                <line x1="125" y1="295" x2="125" y2="335"/>
                                <line x1="140" y1="295" x2="140" y2="335"/>
                                <line x1="155" y1="295" x2="155" y2="335"/>
                                <line x1="170" y1="295" x2="170" y2="335"/>
                                <line x1="185" y1="295" x2="185" y2="335"/>
                                
                                <line x1="105" y1="300" x2="195" y2="300"/>
                                <line x1="105" y1="310" x2="195" y2="310"/>
                                <line x1="105" y1="320" x2="195" y2="320"/>
                                <line x1="105" y1="330" x2="195" y2="330"/>
                            </g>
                            
                            <text x="150" y="318" text-anchor="middle" fill="#404040" font-size="12" font-weight="bold">HUESO</text>
                            
                            <!-- Flechas de fuerza -->
                            <path d="M 150,60 L 150,40" stroke="#FFD700" stroke-width="3" marker-end="url(#arrow)"/>
                            <text x="150" y="35" text-anchor="middle" fill="#FFD700" font-size="10">Fuerza</text>
                            
                            <defs>
                                <marker id="arrow" markerWidth="10" markerHeight="10" refX="5" refY="5" orient="auto">
                                    <polygon points="0 0, 10 5, 0 10" fill="#FFD700"/>
                                </marker>
                            </defs>
                        </svg>
                    </div>
                    <div class="gallery-caption">
                        <h4>La Cadena de Transmisión de Fuerza</h4>
                        <p>El músculo se contrae, el tendón (70% colágeno) transmite la fuerza al hueso con increíble eficiencia. Los tendones pueden soportar más de 10,000 newtons de tensión.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="content-box">
            <h3>⚗️ Notas Finales del Dr. Frankenstein</h3>
            
            <div class="frankenstein-final-notes">
                <p class="note-intro">Del diario personal del Dr. Victor Frankenstein, última entrada antes de su fatídica expedición al Ártico:</p>
                
                <div class="diary-entry">
                    <p class="diary-text">"He pasado años estudiando cada fibra, cada nervio, cada gota de sangre. He disecado centenares de cuerpos, he cartografiado cada órgano. La belleza que he presenciado... es indescriptible."</p>
                    
                    <p class="diary-text">"El corazón que late sin descanso durante 80 años. El cerebro con más conexiones que estrellas en la galaxia. Los músculos que se reparan a sí mismos después de cada desgarro. Esta máquina de carne es perfecta."</p>
                    
                    <p class="diary-text">"¿Y acaso no es el mayor acto de respeto intentar preservar esta perfección? ¿No es noble buscar extender la vida, vencer la entropía, derrotar a la muerte misma?"</p>
                    
                    <p class="diary-text">"Ahora sé que estaba equivocado. La belleza del cuerpo humano no radica solo en su mecánica, por exquisita que sea. Radica en que es temporal. En que cada latido es un regalo prestado. En que la muerte le da significado a la vida."</p>
                    
                    <p class="diary-text">"He creado vida... pero no he creado un alma. He animado carne... pero no he podido darle propósito. He conquistado la muerte... pero he perdido todo lo que hace que la vida valga la pena."</p>
                    
                    <p class="diary-text final-wisdom">"Que estas páginas sirvan no como manual de instrucción, sino como advertencia. Estudien el cuerpo, maravíllense con él, respétenlo... pero recuerden siempre que la verdadera belleza de estar vivo no puede ser replicada en un laboratorio. Es algo que debe ser vivido, amado, y al final... dejado ir."</p>
                </div>
                
                <p class="diary-signature">- Victor Frankenstein<br>12 de Agosto, 1818<br>Última entrada</p>
            </div>
        </section>

        <section class="navigation-links">
            <a href="reanimacion.php" class="nav-button">← Reanimación</a>
            <a href="index.php" class="nav-button">Volver al Inicio →</a>
        </section>
    </main>

    <footer>
        <p>⚗️ Archivo del Dr. Victor Frankenstein · Universidad de Ingolstadt · 1815-1818 ⚗️</p>
        <p>"La vida es bella no porque sea eterna, sino porque no lo es." - V.F.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
