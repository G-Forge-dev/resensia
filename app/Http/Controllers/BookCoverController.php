<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Symfony\Component\HttpFoundation\Response;

class BookCoverController extends Controller
{
    /**
     * Stream the cover stored in the database.
     */
    public function __invoke(Book $book): Response
    {
        abort_if($book->cover_blob === null || $book->cover_mime === null, 404);

        $blob = $book->cover_blob;

        // pdo_pgsql returns bytea columns as stream resources.
        if (is_resource($blob)) {
            $contents = stream_get_contents($blob);

            abort_if($contents === false, 404);

            $blob = $contents;
        }

        abort_unless(is_string($blob), 404);

        return response($blob, 200, [
            'Content-Type' => $book->cover_mime,
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
