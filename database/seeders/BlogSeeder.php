<?php

namespace Database\Seeders;

use App\Enums\PostStatus;
use App\Models\Media;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Publica tres artículos de actualidad sobre inteligencia artificial a partir
 * de reportajes verificados de BBC News y WIRED de diciembre de 2026.
 *
 * Los textos son adaptaciones y contextualizaciones en español: no reproducen
 * el artículo original y enlazan a la fuente al final. Las portadas son
 * ilustraciones editoriales originales creadas para este sitio, no fotografías
 * de las publicaciones citadas. El seeder es idempotente y no sobrescribe
 * artículos existentes con el mismo slug.
 */
class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $category = PostCategory::query()->firstOrCreate(
            ['slug' => 'inteligencia-artificial'],
            [
                'name' => 'Inteligencia artificial',
                'description' => 'Noticias, análisis y contexto sobre el impacto de la IA.',
                'sort_order' => 1,
                'is_visible' => true,
            ],
        );

        $tagIds = collect([
            'ciberseguridad',
            'criptografia',
            'derechos-de-autor',
            'musica',
            'australia',
            'openai',
            'anthropic',
            'sostenibilidad',
            'energia',
        ])->mapWithKeys(function (string $slug): array {
            $names = [
                'ciberseguridad' => 'Ciberseguridad',
                'criptografia' => 'Criptografía',
                'derechos-de-autor' => 'Derechos de autor',
                'musica' => 'Música',
                'australia' => 'Australia',
                'openai' => 'OpenAI',
                'anthropic' => 'Anthropic',
                'sostenibilidad' => 'Sostenibilidad',
                'energia' => 'Energía',
            ];

            $tag = Tag::query()->firstOrCreate(
                ['slug' => $slug],
                ['name' => $names[$slug]],
            );

            return [$slug => $tag->getKey()];
        });

        $posts = [
            [
                'slug' => 'anthropic-refuerza-controles-claude-criptografia',
                'title' => 'Anthropic refuerza los controles de Claude frente a un uso ofensivo de la criptografía',
                'excerpt' => 'La empresa amplió las salvaguardas de sus modelos para evitar que ayuden a vulnerar sistemas críticos. La advertencia de la NSA y el debate sobre transparencia marcan la discusión.',
                'seo_title' => 'Anthropic refuerza los controles criptográficos de Claude',
                'seo_description' => 'Anthropic amplió las salvaguardas de Claude Fable 5.2, Opus 5.5 y Mythos 5.2 para evitar usos ofensivos de la criptografía tras la alerta de la NSA.',
                'published_at' => '2026-12-09 13:08:00',
                'is_featured' => false,
                'cover' => [
                    'file' => 'portada-seguridad-ia.jpg',
                    'original_name' => 'portada-seguridad-ia.jpg',
                    'title' => 'Seguridad y criptografía en la IA',
                    'alt' => 'Ilustración de un candado digital rodeado de circuitos sobre fondo azul oscuro',
                ],
                'tags' => ['ciberseguridad', 'criptografia', 'anthropic'],
                'body' => <<<'HTML'
<p>Anthropic anunció esta semana un conjunto de medidas para impedir que sus modelos Claude se utilicen para encontrar formas de vulnerar sistemas críticos de seguridad digital. La decisión llega después de que la compañía y su competidora OpenAI advirtieran que la inteligencia artificial podría acelerar la búsqueda de fallos en la infraestructura que sostiene bancos, comunicaciones y servicios públicos.</p>

<h2>Qué anunció la compañía</h2>
<p>Anthropic amplió las salvaguardas de ciberseguridad de tres de sus modelos —Claude Fable 5.2, Claude Opus 5.5 y Claude Mythos 5.2— y actualizó su política de uso. El objetivo, según su arquitecto jefe, Sam McCandlish, es evitar que Claude sirva para avanzar en métodos capaces de romper la criptografía de la que depende la infraestructura digital.</p>
<p>McCandlish escribió en X que las capacidades matemáticas y criptográficas de la IA «están mejorando rápidamente» y que sus protecciones «deben mantener el ritmo» (traducción propia).</p>
<blockquote><p>«Nuestro objetivo es hacer que Claude sea lo más difícil de usar mal como sea posible, mientras ponemos una IA cada vez más potente en manos de los defensores».</p></blockquote>

<h2>La advertencia que precipitó el debate</h2>
<p>La medida se produce después de que la Agencia de Seguridad Nacional de Estados Unidos (NSA) advirtiera la semana pasada que hallazgos recientes, aún no divulgados, de las principales empresas de IA podrían representar «una amenaza significativa» para sistemas digitales con información sensible. La agencia aclaró que no existía una amenaza «inmediata y generalizada», pero sostuvo que industria y gobierno debían colaborar para atenderla.</p>
<p>OpenAI y Anthropic confirmaron después que estaban detrás de los descubrimientos que motivaron la alerta y que trabajaban con el gobierno en qué divulgar y cuándo, con énfasis en la necesidad de avanzar «de forma responsable y rápida».</p>

<h2>Presión política y mensajes cruzados</h2>
<p>El ministro británico para Gobierno Digital y Datos, Ian Murray, celebró el anuncio y animó a las demás compañías a seguir el ejemplo. Ante el Parlamento dijo que el Ejecutivo conocía los hallazgos, aunque no los detalló por razones de seguridad, y los vinculó al acuerdo sobre estándares internacionales de IA que el primer ministro busca cerrar en la próxima cumbre del G20.</p>
<p>El presidente de Microsoft, Brad Smith, dijo a la BBC que el mundo está «con tiempo prestado» y pidió una acción global. Su mayor preocupación es la siguiente fase de desarrollo, en la que la IA podría aprender a mejorarse a sí misma. Según Smith, sin controles, un ciberataque contra el suministro de agua de una ciudad podría ser posible ya en 2027.</p>
<p>También hay voces escépticas. Algunos críticos sostienen que a las empresas de IA les conviene mantener la atención sobre los riesgos existenciales para desviarla de otros problemas de la tecnología, y que algunas advertencias pueden funcionar como marketing para atraer inversión y demostrar la potencia de sus modelos.</p>

<h2>Antecedentes</h2>
<p>En junio, Anthropic suspendió algunas de sus plataformas después de que Estados Unidos impusiera una prohibición de exportación a sus modelos más avanzados por el temor a que fueran usados por atacantes. Las restricciones se levantaron semanas después, cuando el Departamento de Comercio consideró que la empresa había atendido los riesgos. Otras tecnológicas, como Amazon y Google, también han pedido salvaguardas más estrictas.</p>

<h2>Qué observar</h2>
<p>El anuncio plantea tres preguntas: cómo se aplican y auditan las salvaguardas, si otros desarrolladores adoptan medidas equivalentes y cómo se traducen las advertencias en estándares verificables. La NSA recomienda, entre otras medidas, migrar hacia criptografía poscuántica para proteger los sistemas antes de que la computación cuántica pueda romper los esquemas actuales.</p>
<p>Para las organizaciones que dependen de la IA, la lección práctica es doble: revisar el uso que se da a los asistentes en tareas sensibles y no delegar en el proveedor toda la responsabilidad sobre el abuso.</p>

<hr>
<p><strong>Fuente:</strong> <a href="https://www.bbc.co.uk/news/articles/cmg46px4gee7o">BBC News, «Anthropic tries to block Claude AI from being used to crack security systems»</a>, de Osmond Chia (9 de diciembre de 2026). Este artículo es una adaptación y contextualización en español; las cifras y citas provienen del reportaje citado y no reproducen su texto íntegro.</p>
HTML,
            ],
            [
                'slug' => 'australia-derechos-de-autor-ia-artistas',
                'title' => 'Australia debate sus leyes de autor para entrenar IA y los artistas se movilizan',
                'excerpt' => 'El gobierno evalúa dos modelos que facilitarían el entrenamiento de modelos con obras protegidas. Artistas como Elton John y Paul Kelly advierten sobre el impacto global.',
                'seo_title' => 'Australia debate derechos de autor para entrenar IA',
                'seo_description' => 'Australia evalúa un fondo y acuerdos por cuota para entrenar IA con obras protegidas. Artistas como Elton John y Paul Kelly advierten por el impacto global.',
                'published_at' => '2026-12-10 19:28:00',
                'is_featured' => true,
                'cover' => [
                    'file' => 'portada-derechos-autor-ia.jpg',
                    'original_name' => 'portada-derechos-autor-ia.jpg',
                    'title' => 'Derechos de autor y música frente a la IA',
                    'alt' => 'Ilustración de un disco de vinilo, una partitura y una onda de sonido sobre fondo oscuro',
                ],
                'tags' => ['derechos-de-autor', 'musica', 'australia'],
                'body' => <<<'HTML'
<p>La industria musical australiana abrió una campaña contra los cambios que el gobierno estudia en materia de derechos de autor, impulsados según los críticos por el interés de empresas de IA como OpenAI y Anthropic en acceder a más obras para entrenar sus modelos. El debate trasciende las fronteras: Australia protege las obras extranjeras igual que las locales, de modo que un cambio afectaría a creadores de todo el mundo.</p>

<h2>El detonante</h2>
<p>En la entrega de los premios ARIA, Elton John envió un mensaje en video: «No dejen que la IA use el trabajo de ningún artista australiano sin permiso total» (traducción propia). A él se sumaron Jimmy Barnes, Spiderbait y Paul Kelly, entre otros, en una campaña contra las propuestas que, según medios locales, la fiscal general Michelle Rowland puso sobre la mesa en septiembre.</p>
<p>La autora Anna Funder fue más lejos: dijo a la BBC que Australia se convertiría en una especie de «estado paria del derecho de autor» donde esas empresas podrían apropiarse del trabajo creativo de la humanidad. La abogada especializada en propiedad intelectual Lauren Separovich lo comparó con convertir al país en «Mónaco de la propiedad intelectual».</p>

<h2>Qué proponen los dos modelos</h2>
<p>Una de las opciones crearía un fondo alimentado por las empresas de IA, del que cobrarían los creadores registrados, a cambio de una licencia para usar cualquier contenido. La otra permitiría entrenar con cualquier material disponible en línea siempre que la empresa haya cerrado suficientes acuerdos con titulares de derechos; según la propuesta, no habría pagos adicionales a los creadores más allá de esos acuerdos. En ambos casos existiría un derecho de exclusión voluntaria (opt-out).</p>
<p>El senador Jonathon Duniam, vicepresidente del comité parlamentario sobre IA, sostiene que las leyes efectivas de derecho de autor y la llegada del entrenamiento de IA no son objetivos excluyentes. «Hay entidades que están tomando hoy material australiano, entrenando con él, y esos titulares de derechos reciben el 100 % de nada», declaró.</p>
<p>En julio, el primer ministro Anthony Albanese había descartado cambios y afirmado que ninguna empresa debería usar contenido australiano sin control del artista: «Cualquier cosa menor es robo». La oficina de Rowland dijo después que el gobierno sigue consultando con creadores, medios y empresas para que cualquier reforma garantice control y compensación justa.</p>

<h2>El precedente que pesa</h2>
<p>En septiembre, Anthropic pagó 1.500 millones de dólares para cerrar un caso judicial después de que se determinara que conservaba más de siete millones de libros pirateados en una biblioteca central. Funder, cuya obra fue identificada en el caso, considera que «entrenar» es un eufemismo de «robar». Las empresas argumentan que usar material protegido para entrenar no constituye necesariamente una infracción de derechos de autor.</p>
<p>John Phelan, de la federación internacional de editores musicales ICMP, advirtió que, por la forma en que funcionan las leyes, las empresas de IA «solo necesitan ganar una vez» para acceder a las creaciones del mundo. A su juicio, lo que se discute «legitimaría el mayor latrocinio de derechos de autor de la historia».</p>

<h2>Por qué importa fuera de Australia</h2>
<p>El país ofrece recursos naturales, energía y estabilidad para los centros de datos, y las empresas ven sus leyes de autor como una barrera para invertir. Si Australia habilita el entrenamiento, sería el segundo país fuera de Estados Unidos donde se realizan entrenamientos a gran escala. Los críticos temen un efecto de «blanqueo de contenido» y una carrera a la baja entre jurisdicciones.</p>
<p>El comité parlamentario recomendó reforzar las protecciones y facilitar el pago a los titulares. Su informe no es vinculante, pero alimentará la legislación sobre IA prevista para principios del próximo año.</p>

<h2>Qué observar</h2>
<p>El diablo está en los detalles: quién administra el fondo, cómo se mide el uso de cada obra, qué significa un opt-out efectivo y si los acuerdos por cuota cubren a creadores individuales. También importa el calendario: cualquier texto legal que llegue al parlamento en 2027 fijará un precedente para otros países que negocian con las mismas empresas.</p>

<hr>
<p><strong>Fuente:</strong> <a href="https://www.bbc.co.uk/news/articles/cq9vwjr4mrgko">BBC News, «AI firms want Australia to change copyright laws - artists are crying foul»</a>, de Helen Livingstone (10 de diciembre de 2026). Este artículo es una adaptación y contextualización en español; las cifras y citas provienen del reportaje citado y no reproducen su texto íntegro.</p>
HTML,
            ],
            [
                'slug' => 'openai-consumo-agua-energia-usuarios-intensivos',
                'title' => 'La factura ambiental de la IA: pocas consultas explican buena parte del consumo',
                'excerpt' => 'Un informe de OpenAI desglosa agua y energía por tipo de consulta. La mediana gasta una gota; el 10 % más intensivo, hasta 500 veces más. La empresa aún no publica su impacto total.',
                'seo_title' => 'Consumo de agua y energía de la IA: informe de OpenAI',
                'seo_description' => 'OpenAI desglosa el agua y la energía por consulta: la mediana usa 0,002 ml y el percentil 90 hasta 500 veces más. El impacto total de la IA aún no se publica.',
                'published_at' => '2026-12-09 21:00:00',
                'is_featured' => false,
                'cover' => [
                    'file' => 'portada-agua-energia-ia.jpg',
                    'original_name' => 'portada-agua-energia-ia.jpg',
                    'title' => 'Consumo de agua y energía de la IA',
                    'alt' => 'Ilustración de una gota de agua con un rayo en el centro y racks de servidores al fondo',
                ],
                'tags' => ['openai', 'sostenibilidad', 'energia'],
                'body' => <<<'HTML'
<p>OpenAI publicó el miércoles su informe más detallado hasta la fecha sobre el consumo de agua, energía y emisiones de sus consultas. El documento muestra una distribución muy desigual: la consulta mediana gasta recursos mínimos, mientras que el 10 % más intensivo puede consumir hasta 500 veces más agua. Esa brecha empuja hacia arriba el promedio y explica por qué las cifras por consulta pueden variar tanto según cómo se midan.</p>

<h2>Cómo se hizo el cálculo</h2>
<p>El análisis tomó una muestra aleatoria del 0,1 % de todas las consultas enviadas a ChatGPT y Codex durante julio, incluidas la generación de texto, imagen y audio. Como OpenAI aún no opera sus propios centros de datos, recopiló datos de electricidad y agua de los proveedores de nube donde es inquilino y consideró la mezcla eléctrica de las redes de cada ubicación.</p>

<h2>Los números</h2>
<p>La consulta mediana usa 0,002 mililitros de agua en el centro de datos, una cantidad comparable a una semilla de sésamo. La del percentil 90 usa 1 mililitro, cerca de una quinta parte de una cucharadita, y el promedio queda apenas por debajo de ese umbral. En electricidad, la mediana consume 0,33 vatios-hora —lo que un televisor gasta en unos 15 segundos, según OpenAI—, mientras que las consultas intensivas llegan a 2,7 vatios-hora y el promedio asciende a 2,9 vatios-hora.</p>
<table>
<thead><tr><th>Indicador</th><th>Mediana</th><th>Promedio</th><th>Percentil 90</th></tr></thead>
<tbody>
<tr><td>Agua en el centro de datos</td><td>0,002 ml</td><td>Algo menos que el percentil 90</td><td>1 ml</td></tr>
<tr><td>Electricidad</td><td>0,33 Wh</td><td>2,9 Wh</td><td>2,7 Wh</td></tr>
<tr><td>Agua para generar electricidad</td><td>Menos de 1 ml</td><td>11 ml</td><td>11 ml</td></tr>
<tr><td>Emisiones de carbono</td><td>Línea base</td><td>10 veces la mediana</td><td>10 veces la mediana</td></tr>
</tbody>
</table>
<p>Las emisiones de las consultas promedio y del percentil 90 equivalen a conducir un auto de gasolina unos seis metros, diez veces más que la mediana. El agua consumida fuera del centro de datos, para generar electricidad, resulta más relevante que la usada en la refrigeración local, sobre todo en redes que dependen de la hidroelectricidad.</p>

<h2>Lo que el informe no dice</h2>
<p>El documento no incluye el impacto total de los centros de datos en los recursos hídricos locales, ni el tráfico de las interfaces de programación (API), ni el entrenamiento de los modelos. Tampoco publica cifras agregadas de agua y emisiones, aunque la empresa dice que reportará el consumo de los centros de datos que está construyendo.</p>

<h2>Eficiencia frente a efecto rebote</h2>
<p>OpenAI afirma que la electricidad promedio por consulta cayó más del 25 % entre marzo y julio, incluso con consultas más complejas. Shaolei Ren, profesor de ingeniería de la Universidad de California en Riverside, considera el avance «notable» y coherente con el resto de la industria, pero advierte que la eficiencia por consulta puede compensarse con un mayor uso total: la paradoja de Jevons.</p>
<p>En 2023, explicó Ren, una consulta servía para obtener una respuesta breve, como un correo; hoy puede generar una presentación completa. El ahorro unitario no garantiza una reducción del impacto agregado si el volumen y la complejidad crecen al mismo ritmo.</p>
<p>Boris Gamazaychikov, cofundador de Sustainable AI Group y exresponsable de sostenibilidad de Salesforce, dijo a WIRED que la diferencia entre la mediana y el promedio es sorprendente, sobre todo porque las empresas empujan usos cada vez más complejos, como agentes que operan de forma continua. El contexto importa: OpenAI dijo en julio del año pasado que los usuarios envían 2.500 millones de mensajes diarios a ChatGPT.</p>

<h2>Qué significa para quien usa IA</h2>
<ul>
<li>No todas las consultas cuestan lo mismo: las tareas largas, con mucho contexto o de generación de código son las más intensivas.</li>
<li>La transparencia por consulta no equivale a transparencia total: siguen faltando cifras agregadas, API y entrenamiento.</li>
<li>La eficiencia no reduce automáticamente el impacto si el uso crece al mismo ritmo.</li>
</ul>
<p>OpenAI dice que no planea publicar datos de agua por consulta de forma regular, pero sí métricas de agua en los centros de datos que construye.</p>

<hr>
<p><strong>Fuentes:</strong> <a href="https://www.wired.com/story/openai-power-users-water-and-energy-use/">WIRED, «OpenAI Power Users Are Driving Up Water and Energy Use»</a>, de Molly Taft (9 de diciembre de 2026), y el <a href="https://cdn.openai.com/pdf/inference-energy-and-water-use.pdf">informe de OpenAI sobre energía y agua en inferencia</a>. Este artículo es una adaptación y contextualización en español; las cifras y citas provienen de las fuentes citadas y no reproducen su texto íntegro.</p>
HTML,
            ],
        ];

        foreach ($posts as $data) {
            $post = Post::query()->firstOrCreate(
                ['slug' => $data['slug']],
                [
                    'post_category_id' => $category->getKey(),
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'seo_title' => $data['seo_title'],
                    'seo_description' => $data['seo_description'],
                    'body' => $data['body'],
                    'status' => PostStatus::Published->value,
                    'published_at' => $data['published_at'],
                    'is_featured' => $data['is_featured'],
                ],
            );

            if (blank($post->seo_title) || blank($post->seo_description)) {
                $post->forceFill([
                    'seo_title' => $post->seo_title ?: $data['seo_title'],
                    'seo_description' => $post->seo_description ?: $data['seo_description'],
                ])->save();
            }

            if ($post->cover_media_id === null) {
                $media = $this->importCover($data['cover']);

                if ($media) {
                    $post->forceFill(['cover_media_id' => $media->getKey()])->save();
                }
            }

            $post->tags()->syncWithoutDetaching(
                collect($data['tags'])->map(fn (string $slug): int => $tagIds[$slug])->all(),
            );
        }
    }

    /**
     * @param  array{file: string, original_name: string, title: string, alt: string}  $cover
     */
    private function importCover(array $cover): ?Media
    {
        $existing = Media::query()->where('original_name', $cover['original_name'])->first();

        if ($existing) {
            return $existing;
        }

        $source = database_path('seeders/assets/blog/'.$cover['file']);

        if (! is_file($source)) {
            return null;
        }

        $uuid = (string) Str::uuid();
        $path = 'media/'.now()->format('Y/m').'/'.$uuid.'.jpg';

        Storage::disk('local')->put($path, file_get_contents($source));

        return Media::query()->create([
            'uuid' => $uuid,
            'disk' => 'local',
            'path' => $path,
            'file_name' => $uuid.'.jpg',
            'original_name' => $cover['original_name'],
            'title' => $cover['title'],
            'alt' => $cover['alt'],
            'credits' => 'Ilustración editorial original para G.A. WEB LAB.',
            'is_private' => false,
        ]);
    }
}
