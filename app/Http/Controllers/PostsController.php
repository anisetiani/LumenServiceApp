<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    // field yang ditampilkan di XML
    private $fields = ['id', 'title', 'status', 'content', 'user_id', 'created_at', 'updated_at'];

    // validasi Accept Header
    private function acceptOk($accept)
    {
        return $accept === 'application/json' || $accept === 'application/xml';
    }

    // validasi Content-Type Header
    private function contentTypeOk(Request $request)
    {
        return $request->header('Content-Type') === 'application/json';
    }

    // isi satu node XML dari satu post
    private function fillXml($node, $post)
    {
        foreach ($this->fields as $f) {
            $node->addChild($f, htmlspecialchars((string) $post->$f));
        }
    }

    // response satu post (json / xml)
    private function postResponse($post, $accept, $status = 200)
    {
        if ($accept === 'application/json') {
            return response()->json($post, $status);
        }

        $xml = new \SimpleXMLElement('<post/>');
        $this->fillXml($xml, $post);

        return response($xml->asXML(), $status)->header('Content-Type', 'application/xml');
    }

    // response pesan sederhana (json / xml), dipakai untuk delete
    private function messageResponse($data, $accept, $status = 200)
    {
        if ($accept === 'application/json') {
            return response()->json($data, $status);
        }

        $xml = new \SimpleXMLElement('<result/>');
        foreach ($data as $key => $value) {
            $xml->addChild($key, htmlspecialchars((string) $value));
        }

        return response($xml->asXML(), $status)->header('Content-Type', 'application/xml');
    }

    // GET /posts
    public function index(Request $request)
    {
        $accept = $request->header('Accept');

        if (!$this->acceptOk($accept)) {
            return response('Not Acceptable!', 406);
        }

        $posts = Post::OrderBy("id", "DESC")->paginate(10);

        if ($accept === 'application/json') {
            return response()->json($posts->items(), 200);
        }

        $xml = new \SimpleXMLElement('<posts/>');
        foreach ($posts->items() as $item) {
            $this->fillXml($xml->addChild('post'), $item);
        }

        return response($xml->asXML(), 200)->header('Content-Type', 'application/xml');
    }

    // GET /posts/status/{status}
    public function byStatus($status)
    {
        $posts = Post::where('status', $status)->OrderBy('id', 'DESC')->get();
        return response()->json($posts, 200);
    }

    // POST /posts
    public function store(Request $request)
    {
        $accept = $request->header('Accept');

        if (!$this->acceptOk($accept)) {
            return response('Not Acceptable!', 406);
        }

        if (!$this->contentTypeOk($request)) {
            return response('Unsupported Media Type', 415);
        }

        $input = $request->all();
        $post = Post::create($input);

        return $this->postResponse($post, $accept, 200);
    }

    // GET /post/{id}
    public function show(Request $request, $id)
    {
        $accept = $request->header('Accept');

        if (!$this->acceptOk($accept)) {
            return response('Not Acceptable!', 406);
        }

        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        return $this->postResponse($post, $accept, 200);
    }

    // PUT /post/{id}
    public function update(Request $request, $id)
    {
        $accept = $request->header('Accept');

        if (!$this->acceptOk($accept)) {
            return response('Not Acceptable!', 406);
        }

        if (!$this->contentTypeOk($request)) {
            return response('Unsupported Media Type', 415);
        }

        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        $input = $request->all();
        $post->fill($input);
        $post->save();

        return $this->postResponse($post, $accept, 200);
    }

    // DELETE /post/{id}
    public function destroy(Request $request, $id)
    {
        $accept = $request->header('Accept');

        if (!$this->acceptOk($accept)) {
            return response('Not Acceptable!', 406);
        }

        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        $post->delete();

        $message = ['message' => 'deleted successfully', 'post_id' => $id];

        return $this->messageResponse($message, $accept, 200);
    }
}