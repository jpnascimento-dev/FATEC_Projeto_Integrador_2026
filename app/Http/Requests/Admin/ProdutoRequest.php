<?php

namespace App\Http\Requests\Admin;

use App\Models\Produto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validação do formulário de produto (cadastro e edição).
 */
class ProdutoRequest extends FormRequest
{
    /**
     * O acesso já é protegido pelo middleware "admin" nas rotas.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aceita preço digitado no formato brasileiro ("1.234,50" ou "19,90").
     */
    protected function prepareForValidation(): void
    {
        $preco = $this->input('preco');

        if (is_string($preco)) {
            $preco = trim(str_replace(['R$', ' '], '', $preco));

            if (str_contains($preco, ',')) {
                $preco = str_replace(',', '.', str_replace('.', '', $preco));
            }

            $this->merge(['preco' => $preco]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'preco' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'id_categoria' => ['nullable', 'integer', Rule::exists('tbl_categorias', 'id_categoria')],
            'imagem_capa' => ['nullable', 'image', 'max:2048'],
            'data_liberacao' => ['nullable', 'date'],
            'status' => ['nullable', Rule::in(Produto::STATUS)],

            // Materiais entregues após a compra
            'arquivos' => ['nullable', 'array'],
            'arquivos.*' => ['file', 'mimes:pdf,zip,mp4', 'max:51200'],
            'links' => ['nullable', 'array'],
            'links.*.titulo' => ['nullable', 'string', 'max:255'],
            'links.*.url' => ['nullable', 'url', 'max:2048'],

            // Edição: ids de materiais a remover
            'remover_arquivos' => ['nullable', 'array'],
            'remover_arquivos.*' => ['integer'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'titulo.required' => 'Informe o título do produto.',
            'preco.required' => 'Informe o preço do produto.',
            'preco.numeric' => 'O preço deve ser um valor numérico (ex.: 29,90).',
            'preco.min' => 'O preço não pode ser negativo.',
            'id_categoria.exists' => 'A categoria selecionada não existe.',
            'imagem_capa.image' => 'A capa deve ser uma imagem (jpg, png, webp...).',
            'imagem_capa.max' => 'A capa deve ter no máximo 2 MB.',
            'data_liberacao.date' => 'Informe uma data de liberação válida.',
            'status.in' => 'Status inválido.',
            'arquivos.*.mimes' => 'Os materiais devem ser PDF, ZIP ou MP4.',
            'arquivos.*.max' => 'Cada material deve ter no máximo 50 MB.',
            'links.*.url.url' => 'Informe um link válido (começando com http:// ou https://).',
        ];
    }
}
