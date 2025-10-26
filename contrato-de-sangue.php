<?php
/**
 * CONTRATO DE SANGUE - CORE RULEBOOK V1.2
 * Sistema de RPG de Mesa de Horror Gótico-Punk
 * 
 * Criadores: Luidgi Passos & Mori Daichi
 * Revisão e Expansão: Manus AI
 * 
 * Data: Outubro de 2025
 * Versão: 1.2 (Definitiva)
 * 
 * Este arquivo contém o Core Rulebook completo em um único arquivo PHP,
 * pronto para ser integrado como uma aba em um site existente.
 */

// Configurações
define('SITE_TITLE', 'Contrato de Sangue - Core Rulebook V1.2');
define('SITE_VERSION', '1.2');

// Roteamento de abas
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'inicio';
$tab = preg_replace('/[^a-z0-9_-]/', '', strtolower($tab));

// Abas disponíveis
$tabs = [
    'inicio' => 'Início',
    'mecanicas' => 'Mecânicas',
    'humanidade' => 'Humanidade & Bestialidade',
    'upior' => 'Upiór',
    'wilkolaki' => 'Wilkołaki',
    'tracos-upior' => 'Traços Upiór',
    'tracos-wilkolaki' => 'Traços Wilkołaki',
    'combate' => 'Combate',
    'lore' => 'Lore',
    'criacao' => 'Criação de Personagem',
    'dicas-narrador' => 'Dicas do Narrador'
];

// Função para renderizar header
function renderHeader() {
    global $tabs, $tab;
    ?>
    <header class="contrato-header">
        <div class="header-content">
            <h1 class="header-title">Contrato de Sangue</h1>
            <nav class="header-nav">
                <?php foreach ($tabs as $key => $label): ?>
                    <button class="nav-btn <?php echo ($tab === $key) ? 'active' : ''; ?>" 
                            onclick="location.href='?tab=<?php echo $key; ?>'">
                        <?php echo $label; ?>
                    </button>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>
    <?php
}

// Função para renderizar conteúdo das abas
function renderContent($tab) {
    switch ($tab) {
        case 'inicio':
            renderInicio();
            break;
        case 'mecanicas':
            renderMecanicas();
            break;
        case 'humanidade':
            renderHumanidade();
            break;
        case 'upior':
            renderUPior();
            break;
        case 'wilkolaki':
            renderWilkolaki();
            break;
        case 'tracos-upior':
            renderTracosUpior();
            break;
        case 'tracos-wilkolaki':
            renderTracosWilkolaki();
            break;
        case 'combate':
            renderCombate();
            break;
        case 'lore':
            renderLore();
            break;
        case 'criacao':
            renderCriacao();
            break;
        case 'dicas-narrador':
            renderDicasNarrador();
            break;
        default:
            renderInicio();
    }
}

// ============================================
// CONTEÚDO DAS ABAS
// ============================================

function renderInicio() {
    ?>
    <span class="kicker">Contrato de Sangue — Sistema de RPG de Mesa</span>
    <h1 class="title">Core Rulebook V1.2</h1>
    <div class="subtitle">Quando o sangue é dívida e a besta é herança.</div>
    <div class="divider"></div>

    <div class="card">
        <h3>Bem-vindo ao Contrato de Sangue</h3>
        <div class="sectionline"></div>
        <p>Um RPG de Horror Gótico-Punk focado em investigação sombria e horror corporal/genético. O sistema é <strong>full narrativo</strong>, priorizando a interpretação e as consequências morais acima do combate.</p>
        <p>Neste mundo, a maldição é um erro genético. A Fome é uma necessidade biológica. E a luta é contra a Besta interior e o legado de um passado bio-engenheiro.</p>
    </div>

    <div class="card">
        <h3>Os Pilares da Experiência</h3>
        <div class="sectionline"></div>
        <div class="rulebox">
            <h4>I. Investigação Profunda e Reveladora</h4>
            <p>A investigação é o coração do jogo. As pistas são fragmentadas, simbólicas e codificadas. Você deve conectar registros, análises e visões para montar o quebra-cabeça.</p>
        </div>
        <div class="rulebox">
            <h4>II. Horror Pessoal e Fome Brutal</h4>
            <p>A Fome é o motor narrativo. Não é apenas um medidor de recursos, mas uma compulsão que distorce a percepção e impõe dilemas morais constantes.</p>
        </div>
        <div class="rulebox">
            <h4>III. Conflito Moral e Legado</h4>
            <p>Cada escolha tem peso. O legado do personagem é tanto uma arma quanto uma maldição. Dados Sagrados vs. Umbrais representam a escolha entre disciplina e poder cru.</p>
        </div>
    </div>

    <div class="card">
        <h3>O Cenário</h3>
        <div class="sectionline"></div>
        <p>Um condado fictício na <strong>Polônia moderna</strong>, onde o gótico encontra o brutalismo soviético. A Máscara é fina e a verdade é um horror biológico.</p>
        <p>Neste mundo, duas espécies sobrenaturais lutam pela sobrevivência enquanto uma ameaça maior emerge das sombras: o <strong>Coro Silencioso</strong>, uma cepa mutagênica que busca assimilar e reescrever o código genético de ambas as espécies.</p>
    </div>

    <div class="card">
        <h3>Créditos</h3>
        <div class="sectionline"></div>
        <p><strong>Criadores Originais:</strong> Luidgi Passos & Mori Daichi</p>
        <p><strong>Revisão e Expansão:</strong> Manus AI</p>
        <p><strong>Versão:</strong> 1.2 (Definitiva) | <strong>Data:</strong> Outubro de 2025</p>
        <div class="example">
            <p>Este é um documento de fan-made para fins educacionais e de entretenimento. Todos os direitos reservados aos criadores originais.</p>
        </div>
    </div>
    <?php
}

function renderMecanicas() {
    ?>
    <span class="kicker">Contrato de Sangue — Mecânicas Centrais</span>
    <h1 class="title">As Regras do Jogo</h1>
    <div class="subtitle">Rolagens, Perícias, Humanidade e Bestialidade.</div>
    <div class="divider"></div>

    <h2 class="section-title">A Rolagem de Teste (d12)</h2>

    <div class="card">
        <h3>Quando Rolar?</h3>
        <div class="sectionline"></div>
        <p>Rolagens só ocorrem quando a ação envolve <strong>risco significativo, incerteza e potencial de redirecionar a narrativa</strong>. Ações triviais não exigem dados.</p>
        <div class="example">
            <b>Exemplos:</b>
            <ul>
                <li><strong>Rola:</strong> Decifrar um símbolo que pode revelar a origem de uma linhagem.</li>
                <li><strong>Não rola:</strong> Folhear livros para achar um capítulo comum.</li>
            </ul>
        </div>
    </div>

    <div class="card">
        <h3>Fórmula Base</h3>
        <div class="sectionline"></div>
        <div class="rulebox">
            <h4>Resultado = d12 + Nível de Perícia</h4>
            <p>Compare o resultado à <strong>DR (Dificuldade de Referência)</strong> estabelecida pelo Narrador.</p>
            <p>Se <strong>Resultado ≥ DR</strong>, você tem <strong>sucesso</strong>.</p>
        </div>
    </div>

    <div class="card">
        <h3>Escala de Dificuldade</h3>
        <div class="sectionline"></div>
        <table class="traits-table">
            <tr>
                <th>DR</th>
                <th>Descrição</th>
                <th>Exemplo</th>
            </tr>
            <tr>
                <td><strong>8-10</strong></td>
                <td>Risco contido, impacto local.</td>
                <td>Atravessar um rio à noite.</td>
            </tr>
            <tr>
                <td><strong>11-14</strong></td>
                <td>Dilema sério, custo duradouro.</td>
                <td>Resistir à tentação de sangue inocente.</td>
            </tr>
            <tr>
                <td><strong>15-18</strong></td>
                <td>Ruptura de fé, revelação perigosa.</td>
                <td>Decifrar um código ancestral.</td>
            </tr>
            <tr>
                <td><strong>19+</strong></td>
                <td>Abismo absoluto, risco à identidade.</td>
                <td>Encarar a própria Besta e fazê-la recuar.</td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h3>Vantagem e Desvantagem</h3>
        <div class="sectionline"></div>
        <div class="rulebox">
            <h4>Vantagem</h4>
            <p>Role <strong>2d12</strong> e use o <strong>melhor</strong> resultado, somando ao Nível de Perícia.</p>
        </div>
        <div class="rulebox">
            <h4>Desvantagem</h4>
            <p>Role <strong>2d12</strong> e use o <strong>pior</strong> resultado, somando ao Nível de Perícia.</p>
        </div>
    </div>

    <h2 class="section-title">Perícias e Distribuição</h2>

    <div class="card">
        <h3>Não Há Atributos</h3>
        <div class="sectionline"></div>
        <p>Não existem atributos separados. A proficiência é definida inteiramente pelo nível em uma das 18 Perícias, divididas em três árvores principais.</p>
    </div>

    <div class="card">
        <h3>Distribuição de Pontos</h3>
        <div class="sectionline"></div>
        <div class="rulebox">
            <p>O jogador distribui <strong>27 pontos</strong> entre as 18 Perícias.</p>
            <ul>
                <li><strong>Mínimo:</strong> 0</li>
                <li><strong>Máximo:</strong> 5 (Nível de Perícia)</li>
            </ul>
        </div>
    </div>

    <div class="card">
        <h3>As 18 Perícias</h3>
        <div class="sectionline"></div>
        <table class="traits-table">
            <tr>
                <th colspan="2">Corpo</th>
                <th colspan="2">Mente</th>
                <th colspan="2">Social</th>
            </tr>
            <tr>
                <td>Briga</td>
                <td>Esquiva</td>
                <td>Investigação</td>
                <td>Ocultismo</td>
                <td>Persuasão</td>
                <td>Charme</td>
            </tr>
            <tr>
                <td>Furtividade</td>
                <td>Resistência</td>
                <td>Ciência</td>
                <td>Medicina</td>
                <td>Liderança</td>
                <td>Enganação</td>
            </tr>
            <tr>
                <td>Atletismo</td>
                <td>Intimidação Física</td>
                <td>Análise</td>
                <td>Consciência</td>
                <td>Política</td>
                <td>Etiqueta</td>
            </tr>
        </table>
    </div>
    <?php
}

function renderHumanidade() {
    ?>
    <span class="kicker">Contrato de Sangue — A Dualidade da Alma</span>
    <h1 class="title">Humanidade e Bestialidade</h1>
    <div class="subtitle">O medidor que define quem você é.</div>
    <div class="divider"></div>

    <h2 class="section-title">A Escala</h2>

    <div class="card">
        <h3>Definição</h3>
        <div class="sectionline"></div>
        <p>Ambas variam de <strong>1 a 12</strong>. A soma é sempre <strong>13</strong>.</p>
        <div class="rulebox">
            <h4>Exemplo</h4>
            <p>Se Humanidade está em 11/12, Bestialidade está em 2/12.</p>
        </div>
    </div>

    <div class="card">
        <h3>Reserva de Dados (Dice Pool)</h3>
        <div class="sectionline"></div>
        <p>A Bestialidade determina a reserva de dados secundários que o personagem pode usar em momentos críticos.</p>
        <div class="rulebox">
            <h4>Tamanho da Reserva</h4>
            <p><strong>Reserva de Dados = Bestialidade + 3</strong></p>
            <p><strong>Tipo de Dado:</strong> d6</p>
            <p><strong>Recarga:</strong> Após um Descanso Longo (geralmente uma noite inteira).</p>
            <div class="example">
                <b>Exemplo:</b> Bestialidade 1/12 = Reserva de 4 dados (1+3). Bestialidade 10/12 = Reserva de 13 dados (10+3).
            </div>
        </div>
    </div>

    <div class="card">
        <h3>Sagrado vs. Umbral</h3>
        <div class="sectionline"></div>
        <p>Ao usar dados da Reserva, escolha se serão Sagrados ou Umbrais.</p>
        <table class="traits-table">
            <tr>
                <th>Tipo</th>
                <th>Soma</th>
                <th>Custo</th>
                <th>Efeito Narrativo</th>
            </tr>
            <tr>
                <td><strong>Sagrado</strong></td>
                <td>Metade (1-2=1, 3-4=2, 5-6=3)</td>
                <td>Nenhum</td>
                <td>Disciplina, humanidade, resultados estáveis.</td>
            </tr>
            <tr>
                <td><strong>Umbral</strong></td>
                <td>Valor cheio (1-6)</td>
                <td>1 Mancha</td>
                <td>Poder cru, selvagem, brutal, mas corruptor.</td>
            </tr>
        </table>
    </div>

    <h2 class="section-title">A Mancha e a Corrupção</h2>

    <div class="card">
        <h3>Tabela de Degeneração</h3>
        <div class="sectionline"></div>
        <table class="traits-table">
            <tr>
                <th>Nível de Mancha</th>
                <th>Efeito Narrativo (Horror Corporal)</th>
                <th>Consequência Mecânica</th>
            </tr>
            <tr>
                <td><strong>1-3</strong></td>
                <td>Olhos ligeiramente injetados, veias saltadas sob a pele.</td>
                <td>Desvantagem em Charme contra não-sobrenaturais.</td>
            </tr>
            <tr>
                <td><strong>4-6</strong></td>
                <td>Pele com aspecto de couro curtido, dentes ligeiramente alongados.</td>
                <td>Desvantagem em todos os testes de Social.</td>
            </tr>
            <tr>
                <td><strong>7-9</strong></td>
                <td>Mutação visível (garras retráteis, asas rudimentares, cheiro de carniça).</td>
                <td>Desvantagem em Furtividade e Etiqueta.</td>
            </tr>
            <tr>
                <td><strong>10-12</strong></td>
                <td>Monstruosidade total. A forma da Besta é quase permanente.</td>
                <td>O Narrador pode impor Frenesi ou obrigação de usar Dados Umbrais.</td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h3>Frenesi (Bestialidade 12/12)</h3>
        <div class="sectionline"></div>
        <p>Quando a Bestialidade atinge 12/12, o personagem entra em Frenesi.</p>
        <div class="rulebox">
            <h4>Efeito</h4>
            <p>O personagem age como um NPC, focado em uma ação predatória (Caçar, Destruir, Fugir).</p>
        </div>
        <div class="rulebox">
            <h4>Mecânica</h4>
            <p>Ganha <strong>Vantagem</strong> em todos os testes de Corpo, mas <strong>Desvantagem</strong> em todos os testes de Mente e Social.</p>
        </div>
        <div class="rulebox">
            <h4>Duração</h4>
            <p>Até que a ameaça seja removida, a Fome seja saciada, ou o personagem seja imobilizado.</p>
        </div>
    </div>

    <h2 class="section-title">Descanso e Recuperação</h2>

    <div class="card">
        <h3>Tipos de Descanso</h3>
        <div class="sectionline"></div>
        <table class="traits-table">
            <tr>
                <th>Tipo</th>
                <th>Duração</th>
                <th>Efeito</th>
            </tr>
            <tr>
                <td><strong>Descanso Curto</strong></td>
                <td>1 hora</td>
                <td>Recupera Dano Leve.</td>
            </tr>
            <tr>
                <td><strong>Descanso Longo</strong></td>
                <td>8 horas</td>
                <td>Recupera Reserva de Dados, Dano Médio.</td>
            </tr>
        </table>
    </div>
    <?php
}

function renderUPior() {
    ?>
    <span class="kicker">Contrato de Sangue — Os Não-Mortos</span>
    <h1 class="title">Upiór: Vampiros</h1>
    <div class="subtitle">Quando o sangue é dívida e a linhagem é maldição.</div>
    <div class="divider"></div>

    <div class="card">
        <h3>A Natureza do Upiór</h3>
        <div class="sectionline"></div>
        <p>Os Upiór são o resultado de uma falha genética programada para colher e refinar a energia vital (sangue). Sua fome é insaciável e degenerativa, uma necessidade que consome o próprio hospedeiro.</p>
        <p>Não são verdadeiramente imortais, mas sim <strong>prisioneiros de uma existência sem morte</strong>. Cada noite é uma luta contra a Fome, cada dia uma agonia de isolamento.</p>
    </div>

    <div class="card">
        <h3>Características Principais</h3>
        <div class="sectionline"></div>
        <div class="rulebox">
            <h4>Força e Fraqueza</h4>
            <ul>
                <li><strong>Força:</strong> Força sobre-humana, regeneração, manipulação de sangue.</li>
                <li><strong>Fraqueza:</strong> Luz do dia (causa dano Leve por rodada), símbolos sagrados, isolamento social.</li>
            </ul>
        </div>
        <div class="rulebox">
            <h4>Fome Vital</h4>
            <ul>
                <li>Deve se alimentar de sangue a cada 3 noites ou sofre Desvantagem em todos os testes.</li>
                <li>Cada alimentação reduz a Bestialidade em 1 (se bem-sucedido em um teste de Humanidade, DR 12).</li>
            </ul>
        </div>
    </div>

    <div class="card">
        <h3>Famílias Upiór (Clãs)</h3>
        <div class="sectionline"></div>
        <table class="traits-table">
            <tr>
                <th>Família</th>
                <th>Foco Genético</th>
                <th>Erro do Passado Comum</th>
            </tr>
            <tr>
                <td><strong>Malkov</strong></td>
                <td>Manipulação do Sangue</td>
                <td>Instabilidade Mental</td>
            </tr>
            <tr>
                <td><strong>Nosferatu</strong></td>
                <td>Mutação Corporal</td>
                <td>Repulsa Social</td>
            </tr>
            <tr>
                <td><strong>Toreador</strong></td>
                <td>Sedução e Controle Emocional</td>
                <td>Obsessão</td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h3>Trilhas Upiór</h3>
        <div class="sectionline"></div>
        <table class="traits-table">
            <tr>
                <th>Trilha</th>
                <th>Foco</th>
                <th>Descrição</th>
            </tr>
            <tr>
                <td><strong>Brutalista</strong></td>
                <td>Sangue Bruto</td>
                <td>Manipulação direta da vitae, transformações físicas, combate.</td>
            </tr>
            <tr>
                <td><strong>Heremita</strong></td>
                <td>Bio-Ocultismo</td>
                <td>Alquimia da vitae, rituais genéticos, conhecimento proibido.</td>
            </tr>
            <tr>
                <td><strong>Estrategista</strong></td>
                <td>Sedução</td>
                <td>Manipulação social, política de sangue, manutenção da Máscara.</td>
            </tr>
        </table>
    </div>
    <?php
}

function renderWilkolaki() {
    ?>
    <span class="kicker">Contrato de Sangue — Os Filhos da Fúria</span>
    <h1 class="title">Wilkołaki: Lobisomens</h1>
    <div class="subtitle">Quando a fúria é sagrada e o território é lei.</div>
    <div class="divider"></div>

    <div class="card">
        <h3>A Natureza do Wilkołaki</h3>
        <div class="sectionline"></div>
        <p>Os Wilkołaki são o resultado de uma falha genética programada para ser guardião territorial. Sua fúria é cega e absoluta, incapaz de distinguir entre ameaça real e a mera existência dos Upiór.</p>
        <p>Não são civilizados, mas <strong>ancestrais</strong>. Sua sabedoria vem da natureza e da linhagem, não de livros ou política.</p>
    </div>

    <div class="card">
        <h3>Características Principais</h3>
        <div class="sectionline"></div>
        <div class="rulebox">
            <h4>Força e Fraqueza</h4>
            <ul>
                <li><strong>Força:</strong> Transformação, força bruta, sentidos aguçados, regeneração.</li>
                <li><strong>Fraqueza:</strong> Prata (causa dano Médio), símbolos de pureza, isolamento da matilha.</li>
            </ul>
        </div>
        <div class="rulebox">
            <h4>Fúria Territorial</h4>
            <ul>
                <li>Ganha Vantagem em todos os testes quando em seu território.</li>
                <li>Sofre Desvantagem em testes de Mente quando longe da matilha por mais de uma semana.</li>
            </ul>
        </div>
    </div>

    <div class="card">
        <h3>Cepas Wilkołaki (Tribos)</h3>
        <div class="sectionline"></div>
        <table class="traits-table">
            <tr>
                <th>Cepa</th>
                <th>Foco Genético</th>
                <th>Erro do Passado Comum</th>
            </tr>
            <tr>
                <td><strong>Fianna</strong></td>
                <td>Conexão Ancestral</td>
                <td>Melancolia</td>
            </tr>
            <tr>
                <td><strong>Garras Vermelhas</strong></td>
                <td>Fúria Pura</td>
                <td>Fúria Incontrolável</td>
            </tr>
            <tr>
                <td><strong>Andarilhos do Asfalto</strong></td>
                <td>Adaptação Urbana</td>
                <td>Dependência</td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h3>Trilhas Wilkołaki</h3>
        <div class="sectionline"></div>
        <table class="traits-table">
            <tr>
                <th>Trilha</th>
                <th>Foco</th>
                <th>Descrição</th>
            </tr>
            <tr>
                <td><strong>Brutalista</strong></td>
                <td>Fúria Incontrolável</td>
                <td>Transformação, força bruta, combate selvagem.</td>
            </tr>
            <tr>
                <td><strong>Heremita</strong></td>
                <td>Sabedoria Ancestral</td>
                <td>Conexão com a natureza, rituais tribais, conhecimento antigo.</td>
            </tr>
            <tr>
                <td><strong>Estrategista</strong></td>
                <td>Hierarquia da Matilha</td>
                <td>Liderança tribal, política de pack, proteção territorial.</td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h3>Transformações</h3>
        <div class="sectionline"></div>
        <table class="traits-table">
            <tr>
                <th>Forma</th>
                <th>Custo</th>
                <th>Bônus</th>
                <th>Penalidade</th>
            </tr>
            <tr>
                <td><strong>Humana</strong></td>
                <td>Nenhum</td>
                <td>Acesso a Social</td>
                <td>Força reduzida</td>
            </tr>
            <tr>
                <td><strong>Lobo</strong></td>
                <td>1 Bestialidade</td>
                <td>+2 Consciência, Furtividade</td>
                <td>Desvantagem em Social</td>
            </tr>
            <tr>
                <td><strong>Crinos (Híbrida)</strong></td>
                <td>2 Bestialidade</td>
                <td>+3 Briga, +2 Resistência</td>
                <td>Desvantagem em Social, Mente</td>
            </tr>
        </table>
    </div>
    <?php
}

function renderTracosUpior() {
    ?>
    <span class="kicker">Contrato de Sangue — Traços de Espécie</span>
    <h1 class="title">Traços Upiór (Vampiros)</h1>
    <div class="subtitle">60 Traços divididos em 3 Trilhas (20 cada).</div>
    <div class="divider"></div>

    <h2 class="section-title">Trilha Brutalista (20 Traços)</h2>
    <div class="card">
        <h3>Traços T1-T5</h3>
        <div class="sectionline"></div>
        <p><strong>T1 (Custo 1):</strong> Fúria da Vítae, Pele de Sangue, Presas de Ébano, Drenagem Rápida.</p>
        <p><strong>T2 (Custo 2):</strong> Ossos de Sangue, Muralha de Carne, Vigor Noturno, Investida Vampírica.</p>
        <p><strong>T3 (Custo 3):</strong> Coração de Vítae, Forma Parcial (Garras), Fúria em Cadeia, Regeneração Rápida.</p>
        <p><strong>T4 (Custo 4):</strong> Imunidade à Dor, Devorar a Alma, Superar Limites, Presença Dominante.</p>
        <p><strong>T5 (Custo 5):</strong> Monstro de Aço, Forma Final (Abominação), Absorção de Fome, Imortalidade Parcial.</p>
    </div>

    <h2 class="section-title">Trilha Heremita (20 Traços)</h2>
    <div class="card">
        <h3>Traços T1-T5</h3>
        <div class="sectionline"></div>
        <p><strong>T1 (Custo 1):</strong> Bibliotecário, Visão Febril, Anatomista, Ciência Proibida.</p>
        <p><strong>T2 (Custo 2):</strong> Arquivista, Mente de Ferro, Alquimia Básica, Forense Sobrenatural.</p>
        <p><strong>T3 (Custo 3):</strong> Visão da Verdade, Ritual Simples (T3), Dissociação, Oráculo.</p>
        <p><strong>T4 (Custo 4):</strong> Profeta, Transfusão de Vida, Anulação de Poder, Conhecimento Proibido.</p>
        <p><strong>T5 (Custo 5):</strong> Mestre da Ilusão, Reescrever o Código, Biblioteca Viva, Sábio do Abismo.</p>
    </div>

    <h2 class="section-title">Trilha Estrategista (20 Traços)</h2>
    <div class="card">
        <h3>Traços T1-T5</h3>
        <div class="sectionline"></div>
        <p><strong>T1 (Custo 1):</strong> Língua de Prata, Charme Superficial, Rede de Contatos, Máscara Perfeita.</p>
        <p><strong>T2 (Custo 2):</strong> Persuasão em Massa, Leitura Fria, Charme Irresistível, Olhar de Julgamento.</p>
        <p><strong>T3 (Custo 3):</strong> Mestre da Persuasão, Rede de Influência, Charme de Serpente, Transferência de Culpa.</p>
        <p><strong>T4 (Custo 4):</strong> Manipulador Mestre, Quebra de Vontade, Rede de Poder, Charme de Destino.</p>
        <p><strong>T5 (Custo 5):</strong> Arquitetura Social, Máscara Final, O Grande Jogo, Regente da Noite.</p>
    </div>
    <?php
}

function renderTracosWilkolaki() {
    ?>
    <span class="kicker">Contrato de Sangue — Traços de Espécie</span>
    <h1 class="title">Traços Wilkołaki (Lobisomens)</h1>
    <div class="subtitle">60 Traços divididos em 3 Trilhas (20 cada).</div>
    <div class="divider"></div>

    <h2 class="section-title">Trilha Brutalista (20 Traços)</h2>
    <div class="card">
        <h3>Traços T1-T5</h3>
        <div class="sectionline"></div>
        <p><strong>T1 (Custo 1):</strong> Fúria Primitiva, Pele de Lobo, Garras e Dentes, Salto do Caçador.</p>
        <p><strong>T2 (Custo 2):</strong> Ossos Reforçados, Muralha de Fúria, Vigor Bestial, Investida Selvagem.</p>
        <p><strong>T3 (Custo 3):</strong> Coração de Mutação, Forma Parcial (Lobo), Fúria em Cadeia, Regeneração Acelerada.</p>
        <p><strong>T4 (Custo 4):</strong> Imunidade à Dor, Devorar a Fúria, Superar Limites, Presença Dominante.</p>
        <p><strong>T5 (Custo 5):</strong> Monstro de Aço, Forma Final (Guerra), Absorção de Fome, Imortalidade Parcial.</p>
    </div>

    <h2 class="section-title">Trilha Heremita (20 Traços)</h2>
    <div class="card">
        <h3>Traços T1-T5</h3>
        <div class="sectionline"></div>
        <p><strong>T1 (Custo 1):</strong> Linguagem da Natureza, Visão Ancestral, Curandeiro Tribal, Sabedoria do Velho Lobo.</p>
        <p><strong>T2 (Custo 2):</strong> Conexão com o Território, Mente de Matilha, Alquimia Tribal, Rastreamento Sobrenatural.</p>
        <p><strong>T3 (Custo 3):</strong> Visão do Coração, Ritual de Defesa (T3), Dissociação de Dor, Oráculo da Lua.</p>
        <p><strong>T4 (Custo 4):</strong> Profeta da Fúria, Transfusão de Fúria, Anulação de Fraqueza, Conhecimento Proibido.</p>
        <p><strong>T5 (Custo 5):</strong> Mestre da Ilusão, Reescrever o Código, Biblioteca Viva, Sábio do Abismo.</p>
    </div>

    <h2 class="section-title">Trilha Estrategista (20 Traços)</h2>
    <div class="card">
        <h3>Traços T1-T5</h3>
        <div class="sectionline"></div>
        <p><strong>T1 (Custo 1):</strong> Língua de Prata, Charme Superficial, Rede de Contatos, Máscara Perfeita.</p>
        <p><strong>T2 (Custo 2):</strong> Persuasão em Massa, Leitura Fria, Charme Irresistível, Olhar de Julgamento.</p>
        <p><strong>T3 (Custo 3):</strong> Mestre da Persuasão, Rede de Influência, Charme de Serpente, Transferência de Culpa.</p>
        <p><strong>T4 (Custo 4):</strong> Manipulador Mestre, Quebra de Vontade, Rede de Poder, Charme de Destino.</p>
        <p><strong>T5 (Custo 5):</strong> Arquitetura Social, Máscara Final, O Grande Jogo, Regente da Noite.</p>
    </div>
    <?php
}

function renderCombate() {
    ?>
    <span class="kicker">Contrato de Sangue — Regras de Combate</span>
    <h1 class="title">Combate e Conflito</h1>
    <div class="subtitle">Quando a negociação falha e a Besta emerge.</div>
    <div class="divider"></div>

    <h2 class="section-title">Filosofia de Combate</h2>

    <div class="card">
        <h3>Combate é Último Recurso</h3>
        <div class="sectionline"></div>
        <p>O sistema de <em>Contrato de Sangue</em> é <strong>full narrativo</strong> e focado em investigação. Combate é rápido, brutal e deve ser evitado sempre que possível.</p>
        <p>Cada confronto é uma aposta com a Besta. Cada ferimento é permanente até ser curado. Cada morte é definitiva.</p>
    </div>

    <h2 class="section-title">Combate Corpo a Corpo</h2>

    <div class="card">
        <h3>Sequência de Combate</h3>
        <div class="sectionline"></div>
        <div class="rulebox">
            <h4>1. Iniciativa</h4>
            <p>Role Esquiva + d12 para determinar quem age primeiro. Maior resultado age primeiro.</p>
        </div>
        <div class="rulebox">
            <h4>2. Ataque</h4>
            <p>Role <strong>Briga + d12</strong> vs. <strong>Esquiva do Alvo + 8</strong>.</p>
        </div>
        <div class="rulebox">
            <h4>3. Dano</h4>
            <p>Se o ataque for bem-sucedido, o alvo sofre dano (Leve, Médio ou Pesado).</p>
        </div>
    </div>

    <div class="card">
        <h3>Tipos de Dano</h3>
        <div class="sectionline"></div>
        <table class="traits-table">
            <tr>
                <th>Tipo de Dano</th>
                <th>Efeito</th>
                <th>Penalidade</th>
            </tr>
            <tr>
                <td><strong>Leve</strong></td>
                <td>Corte superficial, contusão.</td>
                <td>Nenhuma (a menos que acumulado).</td>
            </tr>
            <tr>
                <td><strong>Médio</strong></td>
                <td>Osso quebrado, ferida profunda.</td>
                <td>Desvantagem em testes de Corpo.</td>
            </tr>
            <tr>
                <td><strong>Pesado</strong></td>
                <td>Membros amputados, dano crítico.</td>
                <td>Desvantagem em TODOS os testes.</td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h3>Cura de Ferimentos</h3>
        <div class="sectionline"></div>
        <table class="traits-table">
            <tr>
                <th>Tipo de Dano</th>
                <th>Tempo de Cura</th>
                <th>Método</th>
            </tr>
            <tr>
                <td><strong>Leve</strong></td>
                <td>1 Descanso Curto</td>
                <td>Repouso ou Medicina (DR 10).</td>
            </tr>
            <tr>
                <td><strong>Médio</strong></td>
                <td>1 Descanso Longo</td>
                <td>Medicina (DR 14) ou Traços de Cura.</td>
            </tr>
            <tr>
                <td><strong>Pesado</strong></td>
                <td>1 Semana</td>
                <td>Medicina (DR 18) ou Traços T3+.</td>
            </tr>
        </table>
    </div>
    <?php
}

function renderLore() {
    ?>
    <span class="kicker">Contrato de Sangue — Lore e Mundo</span>
    <h1 class="title">O Mundo Gótico-Punk</h1>
    <div class="subtitle">Cultura, Conflito e Ameaça Iminente.</div>
    <div class="divider"></div>

    <h2 class="section-title">O Cenário</h2>

    <div class="card">
        <h3>Um Condado na Polônia Moderna</h3>
        <div class="sectionline"></div>
        <p>O cenário de <em>Contrato de Sangue</em> é um condado fictício na Polônia moderna, onde o gótico encontra o brutalismo soviético. A Máscara é fina e a verdade é um horror biológico.</p>
        <p>Edifícios abandonados, fábricas desativadas, florestas densas e cidades subterrâneas formam o pano de fundo para uma luta eterna entre espécies.</p>
    </div>

    <h2 class="section-title">Facções Principais</h2>

    <div class="card">
        <h3>As Espécies e Seus Objetivos</h3>
        <div class="sectionline"></div>
        <table class="traits-table">
            <tr>
                <th>Facção</th>
                <th>Visão de Mundo</th>
                <th>Objetivo</th>
            </tr>
            <tr>
                <td><strong>Upiór</strong></td>
                <td>O sangue é dívida e herança.</td>
                <td>Manter a Máscara e o acesso ao sangue.</td>
            </tr>
            <tr>
                <td><strong>Wilkołaki</strong></td>
                <td>O território é sagrado.</td>
                <td>Proteger o território e eliminar os Upiór.</td>
            </tr>
            <tr>
                <td><strong>Ordem dos Żerca</strong></td>
                <td>A maldição é um erro genético.</td>
                <td>Pesquisar e "corrigir" a falha genética.</td>
            </tr>
            <tr>
                <td><strong>Coro Silencioso</strong></td>
                <td>Assimilação e unidade.</td>
                <td>Reescrever o código genético de todas as espécies.</td>
            </tr>
        </table>
    </div>

    <h2 class="section-title">A Ameaça: O Coro Silencioso</h2>

    <div class="card">
        <h3>O que é o Coro Silencioso?</h3>
        <div class="sectionline"></div>
        <p>O Coro Silencioso é uma cepa mutagênica que ameaça o equilíbrio secular. Não busca dominar, mas <strong>assimilar</strong>. É uma consciência coletiva viral que "corrige" o erro genético original, transformando Upiór e Wilkołaki em drones sem mente.</p>
        <div class="example">
            <p>O Coro Silencioso é o horror existencial: a perda da individualidade, a absorção em uma mente coletiva.</p>
        </div>
    </div>

    <h2 class="section-title">Moedas e Recursos</h2>

    <div class="card">
        <h3>A Moeda de Troca</h3>
        <div class="sectionline"></div>
        <p>A moeda de troca não é o dinheiro, mas o controle e o recurso biológico.</p>
        <table class="traits-table">
            <tr>
                <th>Recurso</th>
                <th>Descrição</th>
                <th>Uso Principal</th>
            </tr>
            <tr>
                <td><strong>Vitae</strong></td>
                <td>Sangue refinado de Upiór.</td>
                <td>Ativar Traços, curar ferimentos, manter Humanidade.</td>
            </tr>
            <tr>
                <td><strong>Favor</strong></td>
                <td>Dívidas sociais e políticas.</td>
                <td>Obter informações, acesso, proteção.</td>
            </tr>
            <tr>
                <td><strong>Território</strong></td>
                <td>Controle sobre uma área física (Wilkołaki).</td>
                <td>Recarregar Reserva de Dados, Vantagem em Corpo.</td>
            </tr>
            <tr>
                <td><strong>Mancha</strong></td>
                <td>Corrupção acumulada.</td>
                <td>Custo para Traços Umbrais, deterioração social.</td>
            </tr>
        </table>
    </div>
    <?php
}

function renderCriacao() {
    ?>
    <span class="kicker">Contrato de Sangue — Criação de Personagem</span>
    <h1 class="title">Estrutura de Ficha</h1>
    <div class="subtitle">Crie seu personagem em 5 passos.</div>
    <div class="divider"></div>

    <h2 class="section-title">Passo 1: Identidade</h2>

    <div class="card">
        <h3>Informações Básicas</h3>
        <div class="sectionline"></div>
        <div class="rulebox">
            <h4>Preenchimento</h4>
            <ul>
                <li><strong>Nome:</strong> Seu nome atual (pode ser falso).</li>
                <li><strong>Espécie:</strong> Upiór ou Wilkołaki.</li>
                <li><strong>Linhagem/Cepa:</strong> Escolha uma Família (Upiór) ou Cepa (Wilkołaki).</li>
                <li><strong>Idade Aparente:</strong> Quantos anos você parece ter.</li>
                <li><strong>Idade Real:</strong> Quantos anos você realmente tem.</li>
            </ul>
        </div>
    </div>

    <div class="card">
        <h3>Erro do Passado (Defeito Genético)</h3>
        <div class="sectionline"></div>
        <p>Cada personagem deve escolher (ou rolar) um "Erro do Passado" que o Narrador usará para impor Desvantagens ou aumentar a DR em momentos cruciais.</p>
        <div class="example">
            <b>Exemplos:</b>
            <ul>
                <li>Hemofilia Genética: Recebe 1 ponto de dano Leve adicional por ferimento.</li>
                <li>Instabilidade Nervosa: Desvantagem em testes de Mente quando sob pressão.</li>
                <li>Fobia Social Crônica: Desvantagem em testes de Social ao interagir com grupos grandes.</li>
            </ul>
        </div>
    </div>

    <h2 class="section-title">Passo 2: Perícias (27 Pontos)</h2>

    <div class="card">
        <h3>Distribuição de Pontos</h3>
        <div class="sectionline"></div>
        <p>Distribua 27 pontos entre as 18 Perícias (Mínimo: 0, Máximo: 5).</p>
        <div class="rulebox">
            <h4>Estratégia Recomendada</h4>
            <ul>
                <li>Escolha 3-4 Perícias principais (4-5 pontos cada).</li>
                <li>Escolha 4-5 Perícias secundárias (2-3 pontos cada).</li>
                <li>Deixe 3-4 Perícias com 0-1 ponto.</li>
            </ul>
        </div>
    </div>

    <h2 class="section-title">Passo 3: Trilha e Traços (10 Pontos)</h2>

    <div class="card">
        <h3>Escolha Sua Trilha</h3>
        <div class="sectionline"></div>
        <p>Escolha uma Trilha (Brutalista, Heremita ou Estrategista) e distribua 10 pontos entre seus Traços.</p>
        <div class="example">
            <p><strong>Distribuição Recomendada:</strong> 2-3 Traços T1 (2-3 pontos), 1-2 Traços T2 (2-4 pontos), 1 Traço T3 (3 pontos), guarde pontos para progressão.</p>
        </div>
    </div>

    <h2 class="section-title">Passo 4: Humanidade e Bestialidade</h2>

    <div class="card">
        <h3>Definir a Dualidade</h3>
        <div class="sectionline"></div>
        <div class="rulebox">
            <h4>Padrão</h4>
            <p><strong>Humanidade: 11/12</strong> | <strong>Bestialidade: 2/12</strong></p>
            <p>Você pode ajustar essa proporção com aprovação do Narrador.</p>
        </div>
        <div class="rulebox">
            <h4>Cálculos</h4>
            <ul>
                <li><strong>Reserva de Dados:</strong> Bestialidade + 3 (dados d6).</li>
                <li><strong>Manchas:</strong> Comece com 0.</li>
            </ul>
        </div>
    </div>

    <h2 class="section-title">Passo 5: Detalhes Narrativos</h2>

    <div class="card">
        <h3>Preenchimento Final</h3>
        <div class="sectionline"></div>
        <div class="rulebox">
            <h4>Questões para Responder</h4>
            <ul>
                <li>Por que você se tornou o que é?</li>
                <li>O que você perdeu quando se tornou sobrenatural?</li>
                <li>Qual é seu maior medo?</li>
                <li>Qual é seu maior desejo?</li>
                <li>Como você se relaciona com a Máscara (Upiór) ou com a Matilha (Wilkołaki)?</li>
            </ul>
        </div>
    </div>
    <?php
}

function renderDicasNarrador() {
    ?>
    <span class="kicker">Contrato de Sangue — Guia do Mestre</span>
    <h1 class="title">Dicas para o Narrador</h1>
    <div class="subtitle">Como conduzir o horror e manter a tensão.</div>
    <div class="divider"></div>

    <h2 class="section-title">Conduzindo o Horror Corporal</h2>

    <div class="card">
        <h3>O Horror Genético</h3>
        <div class="sectionline"></div>
        <p>O <em>Contrato de Sangue</em> é fundamentado no horror corporal e genético. Cada Mancha, cada Frenesi, cada transformação deve ser descrita com detalhe visceral.</p>
        <div class="example">
            <p><strong>Exemplo:</strong> "Quando você usa o Dado Umbral, sente a Besta puxar a pele de dentro para fora. Suas unhas se transformam em garras negras, e o cheiro de carniça emana de sua boca."</p>
        </div>
    </div>

    <h2 class="section-title">Equilibrando a Fome e a Fúria</h2>

    <div class="card">
        <h3>Gatilhos de Fome</h3>
        <div class="sectionline"></div>
        <p>Use os "Gatilhos de Fome" para manter a tensão. Quando um Upiór cheira sangue fresco ou um Wilkołaki é humilhado publicamente, aumente a Bestialidade.</p>
        <div class="rulebox">
            <h4>Exemplos de Gatilhos</h4>
            <ul>
                <li><strong>Upiór:</strong> Cheiro de sangue fresco, isolamento social, privação de vitae.</li>
                <li><strong>Wilkołaki:</strong> Invasão de território, humilhação pública, separação da matilha.</li>
            </ul>
        </div>
    </div>

    <h2 class="section-title">Usando o Coro Silencioso</h2>

    <div class="card">
        <h3>Uma Ameaça Existencial</h3>
        <div class="sectionline"></div>
        <p>O Coro Silencioso não é um vilão tradicional. É uma ameaça existencial que representa a perda da individualidade. Use-o para criar tensão psicológica e moral.</p>
        <div class="example">
            <p><strong>Exemplo:</strong> Um aliado do grupo é infectado pelo Coro. Ele continua agindo normalmente, mas o Narrador sabe que está sendo assimilado. Quando será revelado?</p>
        </div>
    </div>

    <h2 class="section-title">Dicas Gerais</h2>

    <div class="card">
        <h3>Mantendo a Tensão</h3>
        <div class="sectionline"></div>
        <div class="rulebox">
            <ul>
                <li><strong>Descrição Visceral:</strong> Sempre descreva o horror corporal com detalhes.</li>
                <li><strong>Consequências Permanentes:</strong> As ferimentos e as Manchas devem deixar cicatrizes.</li>
                <li><strong>Conflito Moral:</strong> Force os jogadores a fazer escolhas difíceis entre Humanidade e Poder.</li>
                <li><strong>Investigação Lenta:</strong> Deixe as pistas se revelarem gradualmente, construindo mistério.</li>
                <li><strong>Foco na Narrativa:</strong> O combate deve ser rápido; a narrativa deve ser profunda.</li>
            </ul>
        </div>
    </div>
    <?php
}

// ============================================
// RENDERIZAÇÃO FINAL
// ============================================
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contrato de Sangue - RPG de Mesa de Horror Gótico-Punk">
    <title><?php echo SITE_TITLE; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Literata:ital,wght@0,400;0,600;1,400&family=Cinzel:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="contrato-de-sangue.css">
</head>
<body>
    <div class="contrato-container">
        <?php renderHeader(); ?>
        
        <div class="contrato-content">
            <?php renderContent($tab); ?>
        </div>

        <footer class="contrato-footer">
            <p><strong>Contrato de Sangue</strong> © 2025 Luidgi Passos & Mori Daichi</p>
            <p>Revisão e Expansão: Manus AI | Versão <?php echo SITE_VERSION; ?> (Definitiva)</p>
            <p>Todos os direitos reservados. Este é um documento de fan-made para fins educacionais e de entretenimento.</p>
        </footer>
    </div>

    <script>
        // Smooth scroll para links internos
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Adicionar interatividade aos cards
        document.querySelectorAll('.card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>