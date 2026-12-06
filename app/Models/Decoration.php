<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Decoration extends Model
{
    use HasFactory;

    public const KINDS = [
        'cup', 'roses', 'plant', 'candle', 'hourglass', 'crystal_ball', 'lamp',
        'cat', 'tea_set', 'music_box', 'quill', 'brujula', 'photo_frame', 'vase',
        'lantern', 'clock', 'key', 'globe', 'typewriter', 'open_book', 'owl',
        'gato_negro', 'gato_blanco', 'conejo', 'zorro', 'erizo',
        'dragon_verde', 'dragon_violeta', 'dragon_negro', 'pajaro_sobre_rama',
        'reloj_de_media_noche', 'estrella_dorada', 'calendario_de_ano_nuevo',
        'botella_decorativa', 'fuegos_artificiales', 'globo_festivo',
        'carta_de_amor', 'ramo_de_rosas_rojas', 'caja_de_chocolates',
        'corazon_de_cristal', 'vela_romantica', 'taza_de_corazones', 'oso_decorativo',
        'vela_clasica', 'vela_floral', 'vela_dentro_de_un_frasco',
        'candelabro_antiguo', 'lampara_de_escritorio', 'lampara_vintage',
        'lampara_de_cristal', 'lampara_lunar',
        'tulipanes', 'mariposas', 'corona_floral', 'nido_de_pajaros',
        'girasol', 'lavanda', 'hortensias', 'orquidea', 'cactus',
        'suculentas', 'helecho', 'terrario', 'ramo_de_flores_secas',
        'planta_colgante',
        'regadera_vintage', 'cesta_de_flores', 'jardin_en_miniatura', 'jarron_primaveral',
        'libro_con_flor', 'pila_de_libros_especiales', 'pluma', 'libro_encantado', 'sujetalibros',
        'pergamino', 'diario_antiguo', 'cuaderno_floral', 'gafas_de_lectura',
        'caja_de_correspondencia',
        'conchas_marinas', 'botella_con_mensaje', 'faro_de_miniatura', 'limonada',
        'flores_tropicales', 'sombrero_de_verano', 'cofre_marino', 'estrella_de_mar',
        'pulseras_de_amistad', 'carta_con_sello', 'regalos_con_lazos',
        'corazones_de_colores', 'margaritas', 'tazas_de_amistad',
        'calabaza_iluminada', 'calabaza_rosa', 'fantasma_adorable',
        'gato_negro_con_sombrero', 'sombrero_de_bruja', 'caldero_pequeno',
        'pocion_misteriosa', 'casa_encantada', 'murcielago', 'vela_de_octubre',
        'hojas_secas', 'bellotas', 'hongos_otonales', 'taza_de_bebida_caliente',
        'pequena_calabaza', 'vela_aromatica', 'cesta_otonal', 'ramo_de_hojas_otonal',
        'arbol_de_navidad', 'arbol_navideno_rosa', 'regalos_navidad', 'esfera_de_nieve',
        'corona_navidena', 'baston_de_caramelo', 'galleta_de_jengibre', 'cascanueces',
        'muneco_de_nieve', 'reno', 'tren', 'farol_navideno',
        'taza_de_chocolate_caliente', 'estrella_de_navidad', 'guirnalda',
        'taza_de_ceramica_floral', 'taza_de_cafe', 'tetera_antigua', 'cafetera',
        'frasco_de_galletas', 'plato_con_pastel', 'cofre_de_madera',
        'cesta_de_mimbre', 'cojin_decorativo', 'pequena_manta',
        'arbol_pequeno', 'bandeja_de_desayuno', 'bonsai',
        'cristal_de_amatista', 'cristal_rosa', 'cristal_verde',
        'pocion_de_amor', 'pocion_de_suenos', 'pocion_de_estrellas',
        'grimario_encantado', 'luna_creciente', 'cofre_magico',
        'botella_con_luces', 'castillo_en_miniatura', 'hongo_encantado',
        'espada',
    ];

    public const COLORS = ['rose', 'cream', 'green', 'forest', 'gold', 'clay'];

    protected $fillable = [
        'shelf_id', 'kind', 'color', 'after_book_id', 'sort',
        'band', 'x', 'scale', 'z_index',
    ];

    protected function casts(): array
    {
        return [
            'band' => 'integer',
            'x' => 'float',
            'scale' => 'float',
            'z_index' => 'integer',
        ];
    }

    public function scopePlaced(Builder $query): Builder
    {
        return $query->whereNotNull('shelf_id');
    }

    public function scopeInInventory(Builder $query): Builder
    {
        return $query->whereNull('shelf_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shelf(): BelongsTo
    {
        return $this->belongsTo(Shelf::class);
    }

    public function afterBook(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'after_book_id');
    }
}
