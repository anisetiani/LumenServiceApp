<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PostsController extends Controller
{
    private $fields = ['id', 'title', 'status', 'content', 'user_id', 'created_at', 'updated_at'];

    private function acceptOk($accept)
    {
        return $accept === 'application/json' || $accept === 'application/xml';
    }

    private function contentTypeOk(Request $request)
    {
        return $request->header('Content-Type') === 'application/json';
    }

    private function fillXml($node, $post)
    {
        foreach ($this->fields as $f) {
            $node->addChild($f, htmlspecialchars((string) $post->$f));
        }
    }

    private function postResponse($post, $accept, $status = 200)
    {
        if ($accept === 'application/json') {
            return response()->json($post, $status);
        }

        $xml = new \SimpleXMLElement('<post/>');
        $this->fillXml($xml, $post);

        return response($xml->asXML(), $status)->header('Content-Type', 'application/xml');
    }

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

    // response 403
    private function forbidden()
    {
        return response()->json([
            'success' => false,
            'status' => 403,
            'message' => 'You are unauthorized'
        ], 403);
    }

    // GET /posts
    public function index(Request $request)
    {
        $accept = $request->header('Accept');

        if (!$this->acceptOk($accept)) {
            return response('Not Acceptable!', 406);
        }

        // authorization
        if (Gate::denies('read-post')) {
            return $this->forbidden();
        }

        if (Auth::user()->role === 'admin') {
            // kalau admin, akan query semua posts record
            $posts = Post::OrderBy("id", "DESC")->paginate(2);
        } else {
            // kalau bukan admin, hanya post sesuai user id yang login
            $posts = Post::where(['user_id' => Auth::user()->id])->OrderBy("id", "DESC")->paginate(2);
        }
        // authorization end

        if ($accept === 'application/json') {
            $p = $posts->toArray();

            $response = [
                "total_count" => $p["total"],
                "limit" => $p["per_page"],
                "pagination" => [
                    "next_page" => $p["next_page_url"],
                    "current_page" => $p["current_page"]
                ],
                "data" => $p["data"]
            ];

            return response()->json($response, 200);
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

        // authorization
        if (Gate::denies('create-post')) {
            return $this->forbidden();
        }
        // authorization end

        $input = $request->all();

        // validation
        $validationRules = [
            'title' => 'required|min:5',
            'content' => 'required|min:10',
            'status' => 'required|in:draft,published',
            'user_id' => 'required|exists:users,id'
        ];

        $validator = Validator::make($input, $validationRules);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }
        // validation end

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

        // authorization
        if (Gate::denies('show-post', $post)) {
            return $this->forbidden();
        }
        // authorization end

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

        $input = $request->all();

        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        // authorization
        // check if current user is authorized to do this action
        if (Gate::denies('update-post', $post)) {
            return $this->forbidden();
        }
        // authorization end

        // validation
        $validationRules = [
            'title' => 'required|min:5',
            'content' => 'required|min:10',
            'status' => 'required|in:draft,published',
            'user_id' => 'required|exists:users,id'
        ];

        $validator = Validator::make($input, $validationRules);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }
        // validation end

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

        // authorization
        if (Gate::denies('delete-post', $post)) {
            return $this->forbidden();
        }
        // authorization end

        $post->delete();

        $message = ['message' => 'deleted successfully', 'post_id' => $id];

        return $this->messageResponse($message, $accept, 200);
    }
}