<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class MovieRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $coverImageRule = $this->isMethod('post')
            ? 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
            : 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048';

        return [
            'title'       => 'required|string|max:255',
            'summary'     => 'required|string',
            'cover_image' => $coverImageRule,
            'genres'      => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'tags'        => 'required|string|max:255',
            'imdb_rating' => 'required|numeric|min:0|max:10',
            'pdf_link'    => 'required|url',
        ];
    }

    /**
     * Get the body parameters for API documentation.
     *
     * @return array
     */
    public function bodyParameters()
    {
        return [
            'title' => [
                'description' => 'Title of the movie',
                'example' => 'Inception',
            ],
            'summary' => [
                'description' => 'Detailed summary of the movie',
                'example' => 'A mind-bending thriller about dream-sharing...',
            ],
            'cover_image' => [
                'description' => 'Cover image for the movie',

            ],
            'genres' => [
                'description' => 'Comma-separated list of genres',
                'example' => 'Sci-Fi,Action',
            ],
            'author' => [
                'description' => 'Director or main author',
                'example' => 'Christopher Nolan',
            ],
            'tags' => [
                'description' => 'Optional comma-separated tags',
                'example' => 'thriller,dream',
                'required' => false,
            ],
            'imdb_rating' => [
                'description' => 'IMDb rating between 0-10',
                'example' => 8.8,
            ],
            'pdf_link' => [
                'description' => 'Optional URL to movie PDF',
                'example' => 'https://example.com/movie.pdf',
                'required' => false,
            ],
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  Validator  $validator
     * @return void
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => 0,
            'message' => 'Validation error',
            'errors' => $validator->errors()
        ], 422));
    }
}