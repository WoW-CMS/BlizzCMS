<?php

namespace App\Controllers;

use App\Models\News as NewsModel;

class News extends BaseController
{
    public function index()
    {
        $model = new NewsModel();
        $data = [
            'articles' => $model->orderBy('created_at', 'DESC')->paginate(25),
            'pager' => $model->pager,
        ];

        return view('news/index', $data);
    }

    public function show(int $id, string $slug)
    {
        $article = (new NewsModel())->where('id', $id)->where('slug', $slug)->first();
        if (! $article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        db_connect()->table('news')->set('views', 'views + 1', false)->where('id', $id)->update();

        return view('news/show', [
            'article' => $article,
            'safeContent' => $this->sanitizeArticle((string) ($article->content ?? '')),
        ]);
    }

    private function sanitizeArticle(string $html): string
    {
        if (! class_exists(\HTMLPurifier::class)) {
            return nl2br(esc(strip_tags($html)));
        }

        $config = \HTMLPurifier_Config::createDefault();
        $config->set('Core.Encoding', 'UTF-8');
        $config->set('HTML.Allowed', 'a[href|title],b,br,em,h1,h2,h3,h4,h5,h6,i,img[src|alt|width|height],li,ol,p,span,strong,sub,sup,table,tbody,td,th,thead,tr,ul');
        $config->set('Attr.AllowedFrameTargets', ['_blank']);
        return (new \HTMLPurifier($config))->purify($html);
    }
}
