<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Area;
use App\Models\ModeloAnatomico3D;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Modelo3DSeeder extends Seeder
{
    public function run(): void
    {
        $animais = [
            1 => 'Ave',
            3 => 'Canino',
            4 => 'Equino',
            6 => 'Ovino',
        ];

        $descricao = [
            1 => [
                    1 => 'Conjunto de órgãos do trato digestório isolado do galo, como esôfago, papo, estômago (proventrículo e moela), intestino delgado (duodeno e jejuno, o íleo não está visível, mas encontra-se entre os dois cecos), intestino grosso (cecos e cólon-reto) e cloaca.',
                    2 => 'Como a ave não tem diafragma dividindo a grande cavidade em tórax e abdome, denomina-se cavidade celomática o espaço onde a maioria dos órgãos se encontram. No modelo, é possível observar órgãos do sistema digestório, circulatório e respiratório.',
                    3 => 'Nesse modelo, são mostrados os músculos profundos do peito e do membro pélvico do galo.',
                    4 => 'Os principais músculos superficiais do galo são apresentados nesse modelo.',
                    5 => 'No modelo, foi retirado o fígado para visualizar os demais órgãos da cavidade celomática, como pulmão, baço, moela, proventrículo e intestino delgado. Na região cervical, outros órgãos são mostrados.',
                    6 => 'Girando o modelo para a direita, estão mapeados os segmentos do oviduto isolado da galinha, ressaltando a posição do cólon-reto quando conflui com a vagina, na cloaca.',
                    7 => 'Sistema reprodutor da galinha, mostrando a posição do ovário em relação ao oviduto, dentro da cavidade celomática.',
                    8 => 'Girando levemente o modelo para a direita, localiza-se a cavidade celomática, com apenas alguns órgãos do sistema urogenital, como testículos, rins (dorsais aos testículos) e o ducto deferente direcionando-se à cloaca.',
                ],
            3 => [
                    9 => 'O baço é um órgão do sistema linfático e no cão tem o formato de halteres. No modelo, observa-se uma ruptura parcial na região média, um achado de necropsia.',
                    10 => 'O coração apresenta regiões como a base e o ápice. Na base encontram-se os principais vasos, como aorta, artéria pulmonar, veias cavas, veias pulmonares.',
                    11 => 'O trato gastrointestinal inicial do cão é mostrado no modelo. O estômago é unicavitário e o duodeno tem uma trajetória em formato de “U”, sempre acompanhando o pâncreas. O espécime apresenta mesoduodeno, contendo abundante tecido adiposo, ocultando, em algumas partes, o pâncreas.',
                    12 => 'O fígado do carnívoro ocupa ambos os antímeros da região cranial da cavidade abdominal e apresenta o maior número de lobos entre as espécies domésticas. A veia cava caudal aflora na face parietal, cujo formato de cúpula é devido ao revestimento do diafragma. A veia porta-hepática localiza-se na face visceral.',
                    13 => 'Trato gastrointestinal completo de cão. Após a região pilórica do estômago inicia-se o intestino delgado com o duodeno. Observa-se o formato em “U” do duodeno e o pâncreas aderido ao mesoduodeno e ao tecido adiposo local. Ventralmente observa-se o jejuno e mesentério com seus vasos. O íleo encontra-se próximo ao ceco, à direita. O intestino grosso continua-se à esquerda com o cólon ascendente (“maior”) e transverso, em seguida o cólon descendente (“menor”), direcionado caudalmente até o reto.',
                    14 => 'O íleo é o último segmento do intestino delgado e encontra o ceco à direita da cavidade abdominal. No cão o ceco é de tamanho reduzido, assim como o cólon ascendente (ou “maior”). O cólon transverso segue para o lado esquerdo e o cólon descente (ou “menor”) se direciona para a cavidade pélvica, onde se torna o reto antes de se abrir no ânus.',
                    15 => 'O jejuno é o maior segmento do intestino delgado. Devido ao desenvolvimento embrionário, os vasos que suprem o jejuno tem uma distribuição radial sobre o mesentério, distribuindo a partir da artéria mesentérica cranial ou confluindo para a veia de mesmo nome, com vários linfonodos regionais.',
                    16 => 'Membro torácico de cão para a visualização de músculos profundos como a cabeça acessória do m. tríceps braquial e as cabeças do músculo flexor digital profundo, entre outros.',
                    17 => 'Camada superficial de músculos do membro torácico de cão.',
                    18 => 'Músculos do tronco de cadela, evidenciando alguns músculos da camada média após retirada de músculos superficiais.',
                    19 => 'Membro pélvico de cão, mostrando alguns músculos profundos como M. vasto intermediário e m. flexor digital superficial.',
                    20 => 'Músculos profundos do tronco da cadela, após retirada de alguns músculos médios e superficiais.',
                    21 => 'Camada superficial de músculos do membro pélvico de cão.',
                    22 => 'Camada de músculos superficiais do tronco e fáscias dos membros da cadela.',
                    23 => ' Esqueletopia de órgãos da cavidade torácica e abdominal de cadela.',
                    24 => 'Órgãos de cadela em bloco, desde língua, laringe, traqueia e esôfago até os órgãos contidos nas cavidades torácica, abdominal e pélvica.',
                    25 => 'Laringe, traqueia, brônquios e pulmões de cão. A traqueia de carnívoros apresenta músculo traqueal visível dorsalmente e não apresenta brônquio traqueal.',
                    26 => 'O sistema urogenital da cadela contém útero com cornos longos e próximo às extremidades destes observam-se as bolsas ovarianas, contendo os ovários. A bexiga urinária localiza-se ventralmente ao útero. O pedículo renal é composto pela artéria, veia e nervo renais, além do ureter.',
                    27 => 'Músculos profundos do tronco da cadela.',
                ],
            4 => [
                28 => 'A primeira vértebra torácica apresenta um processo espinhoso menos desenvolvido que o das vértebras seguintes, caracterizando a transição entre as cervicais e as torácicas típicas.',
                29 => 'Assim como as primeiras, as últimas vértebras torácicas apresentam um processo espinhoso menos desenvolvido que o de uma vértebra torácica típica. Todas as vértebras torácicas possuem fóveas costais, que evidenciam sua relação com as costelas.',
                30 => 'As vértebras cervicais C3 a C6 têm morfologia semelhante. O processo espinhoso se torna mais desenvolvido em direção caudal, indicando a transição para as vértebras torácicas.',
                31 => 'As vértebras lombares se destacam pelo processo transverso bem desenvolvido. Nas três primeiras, situadas cranialmente, também estão presentes os processos mamilares.',
                32 => 'A sétima vértebra cervical tem características de transição para o segmento torácico, com processo espinhoso mais evidente e ausência do forame vertebral lateral.',
                33 => 'A oitava vértebra torácica ocupa uma posição intermediária entre as 18 vértebras torácicas do equino. Nessa região, o processo espinhoso é mais desenvolvido, e o processo transverso é curto e possui a fóvea que se articula com o tubérculo da costela.',
                34 => 'A nona vértebra torácica ocupa uma posição intermediária entre as 18 vértebras torácicas do equino. Nessa região, o processo espinhoso é mais desenvolvido, e o processo transverso é curto e possui a fóvea que se articula com o tubérculo da costela.',
                35 => 'O atlas, primeira vértebra cervical, articula-se cranialmente com o côndilo do occipital e caudalmente com o dente do áxis.',
                36 => 'O áxis é a segunda vértebra cervical. Seu dente se articula com o atlas, permitindo movimentos laterais do pescoço e da cabeça.',
                37 => 'O carpo reúne ossos curtos organizados em duas fileiras. A proximal se articula com o rádio-ulna, e a distal, com os metacárpicos. Os ossos proximais recebem nomes conforme sua esqueletopia ou posição. Os distais são numerados de medial para lateral, do cárpico I e II, fusionado, ao cárpico IV.',
                38 => 'O crânio reúne ossos ligados por suturas, que podem evoluir para sinostoses. Ossos como o occipital, o temporal e o zigomático possuem características próprias, incluindo forames, processos e côndilos.',
                39 => 'A escápula integra a cintura escapular e conecta o membro torácico ao esqueleto axial. Sua espinha identifica a face lateral, enquanto a fossa subescapular indica a face medial.',
                40 => 'O esterno equino é constituído por esternébras ósseas e cartilagens. A cartilagem do manúbrio ocupa a extremidade cranial, e a cartilagem xifoide, a caudal.',
                41 => 'Cada membro pélvico do equino possui uma única falange distal, com características relevantes para os sistemas locomotor e tegumentar.',
                42 => 'Cada membro torácico do equino possui uma única falange distal, com características relevantes para os sistemas locomotor e tegumentar.',
                43 => 'O dedo do equino possui três falanges: proximal, média e distal. O modelo não apresenta o sesamoide distal, também chamado de navicular, que se articula com a falange distal.',
                44 => 'Como nos demais equídeos, o fêmur equino possui um terceiro trocanter. Essa saliência óssea fica na face lateral da diáfise e, junto ao trocanter maior, forma a linha intertrocantérica.',
                45 => 'A mandíbula equina possui um processo coronoide voltado dorsalmente e um ângulo arredondado entre o ramo e o corpo. Apresenta dentes característicos e um único forame mental para cada hemimandíbula.',
                46 => 'O equino tem três metacárpicos em cada membro torácico. O metacárpico III é o mais desenvolvido e se articula com a falange proximal. Os metacárpicos II e IV ficam, respectivamente, nas posições medial e lateral e são vestigiais em comparação ao III.',
                47 => 'O metatársico III do equino tem formato mais cilíndrico que o metacárpico III, que é achatado no sentido dorsopalmar. Os metatársicos II e IV são vestigiais e ficam em posição plantar em relação ao III.',
                48 => 'A patela é um osso curto que se articula com a tróclea femoral.',
                49 => 'A pelve é constituída pelo ílio, pelo ísquio e pelo púbis. Esses três ossos confluem para o acetábulo, que se articula com a cabeça do fêmur.',
                50 => 'A ulna equina apresenta um olécrano bem desenvolvido, mas sua diáfise é vestigial e termina na diáfise do rádio. Nos equídeos, esses ossos se unem precocemente por sinostose.',
                51 => 'O sacro equino reúne cinco vértebras unidas por sinostose. O promontório corresponde à borda ventral do corpo da vértebra sacral mais cranial. A linha imaginária entre o promontório e a sínfise púbica define o diâmetro conjugado verdadeiro, uma medida importante na obstetrícia.',
                52 => 'O tarso reúne ossos curtos que constituem a porção mais proximal do pé do equino. O talo se articula com a epífise distal da tíbia e permite ampla flexão e extensão. Os ossos da fileira distal do tarso são numerados de medial para lateral, do társico I e II, fusionado, ao társico IV.',
                53 => 'Na epífise proximal da tíbia, os côndilos se articulam com os côndilos femorais. A tuberosidade da tíbia fica na região cranial, mas “aponta” lateralmente.',
                54 => 'O úmero equino apresenta três tubérculos na epífise proximal, delimitando dois sulcos intertuberculares. A tuberosidade deltoide fica na face lateral, enquanto a cabeça e a fossa do olécrano ocupam a face caudal. No modelo, podem ser observadas as regiões de metáfise, onde as cartilagens de crescimento foram removidas durante a maceração.',

            ],
            6 => [
                55 => 'Caixa torácica evidenciando os órgãos protegidos por ela, após a retirada dos músculos intercostais. Na cavidade torácica, do lado esquerdo observam-se o coração e o pulmão. Na cavidade abdominal, os músculos abdominais foram rebatidos ventralmente. À direita do animal, observam-se o intestino delgado, ventralmente, e o intestino grosso, mais dorsalmente. À esquerda do animal, na cavidade abdominal, verificam-se a face esquerda do rúmen e parte do abomaso.',
                56 => 'Destaque para os músculos profundos do pescoço, órgãos da cavidade torácica, e músculos abdominais da ovelha. São também observados o ligamento nucal, costelas, esterno e pelve, como base para a esqueletopia.',
                57 => 'O esqueleto da ovelha é formado por ossos e cartilagens, e dividido em esqueleto axial (cabeça, vértebras, costelas e esterno) e esqueletos apendiculares torácico (escápula, úmero, rádio-ulna, carpo, metacárpicos e falanges) e pélvico (pelve, fêmur, patela, tíbia, fíbula, tarso, metatarso e falanges).',
                58 => 'O esterno ovino possui esternébras ósseas e cartilagens. A cartilagem do manúbrio é cranial, enquanto a cartilagem xifoide é distal.',
                59 => 'O estômago ovino é pluricavitário, composto por rúmen, retículo, omaso e abomaso. Os três primeiros compartimentos são aglandulares e o abomaso possui mucosa glandular. O rúmen ocupa o antímero esquerdo, o retículo é cranial a ele, o omaso encontra-se à direita do rúmen e o abomaso é cranioventral.',
                60 => 'A língua ovina possui toro lingual próximo à raiz, com muitas papilas lentiformes e valadas. As papilas fungiformes estão espalhadas no corpo e no ápice, entremeadas pelas papilas filiformes. As papilas cônicas podem ser encontradas nas laterais da língua, e são mais abundantes nas bochechas do ovino.',
                61 => 'Músculos do membro pélvico ovino, evidenciando alguns músculos profundos.',
                62 => 'Músculos superficiais do membro pélvico ovino.',
                63 => 'Músculos do membro torácico ovino, com alguns músculos superficiais rebatidos para evidenciar músculos profundos.',
                64 => 'Músculos e fáscias superficiais do corpo do ovino.',
                65 => 'Sistema respiratório do ovino, mostrando a formação de uma crista dorsal à traqueia, brônquio traqueal e a lobação típica dos ruminantes.',
                66 => 'Músculos superficiais do membro torácico e alguns nervos do plexo braquial do ovino.',
                67 => 'Nesse modelo, evidenciou-se a musculatura do tronco do ovino.',
                68 => 'Sistema urogenital da ovelha, mostrando também a posição das glândulas adrenais. A bexiga encontra-se vazia, ventral ao útero e ureteres. O aspecto do útero demonstra ser de uma fêmea nulípara.',
            ],
        ];

        $disk = Storage::disk('public');

        foreach ($animais as $pasta => $nomeAnimal) {
            $animal = Animal::where('nome', $nomeAnimal)->firstOrFail();

            $diretorio = "modelos_3d/{$pasta}";

            if (! $disk->exists($diretorio)) {
                $this->command?->warn(
                    "Diretório não encontrado: {$diretorio}"
                );

                continue;
            }

            $ordem = 1;

            foreach ($disk->allFiles($diretorio) as $arquivo) {
                if (strtolower(pathinfo($arquivo, PATHINFO_EXTENSION)) !== 'glb') {
                    continue;
                }

                $nomeArquivo = pathinfo(
                    $arquivo,
                    PATHINFO_FILENAME
                );

                $titulo = Str::of($nomeArquivo)
                    ->replace('_', ' ')
                    ->squish()
                    ->toString();

                $base = preg_replace('/\.glb$/i', '', $arquivo);

                $extensoes = ['png', 'jpg', 'jpeg'];

                $preview = collect($extensoes)
                    ->map(fn ($extensao) => "{$base}.{$extensao}")
                    ->first(fn ($path) => Storage::disk('public')->exists($path));

                $modelo = ModeloAnatomico3D::updateOrCreate(
                    [
                        'arquivo_path' => $arquivo,
                    ],
                    [
                        'titulo' => $titulo,

                        'slug' => Str::slug(
                            "{$nomeAnimal}-{$titulo}"
                        ),

                        'descricao' => null,

                        'preview_image_path' => $preview ?? null,

                        'ordem' => $ordem,

                        'ativo' => true,

                        'animal_id' => $animal->id,

                        'area_id' => Area::where('slug', 'anatomia')->firstOrFail()->id,
                    ]
                );
                if(isset($descricao[$animal->id][$modelo->id])){
                    $modelo->descricao = $descricao[$animal->id][$modelo->id];
                    $modelo->save();
                }
                $ordem++;
            }
        }
    }
}
