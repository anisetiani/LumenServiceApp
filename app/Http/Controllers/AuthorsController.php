<?php
 
namespace App\Http\Controllers;
 
use App\Models\Author;
use Illuminate\Http\Request;
 
class AuthorsController extends Controller
{
    // GET /authors
    public function index()
    {
        $authors = Author::OrderBy("id", "DESC")->paginate(10);
 
        return response()->json($authors, 200);
    }
 
    // GET /authors/{id}
    public function show($id)
    {
        $data = Author::find($id);
 
        if (!$data) {
            return response()->json(['message' => 'Author not found'], 404);
        }
 
        return response()->json($data, 200);
    }
 
    // POST /authors
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|max:100',
            'email' => 'required|email|max:100',
            'address' => 'required|max:100',
            'gender' => 'required|in:Laki-laki,Perempuan'
        ]);
 
        $data = Author::create($request->all());
 
        return response()->json($data, 201);
    }
 
    // PUT /authors/{id}
    public function update(Request $request, $id)
    {
        $data = Author::find($id);
 
        if (!$data) {
            return response()->json(['message' => 'Author not found'], 404);
        }
 
        $this->validate($request, [
            'name' => 'required|max:100',
            'email' => 'required|email|max:100',
            'address' => 'required|max:100',
            'gender' => 'required|in:Laki-laki,Perempuan'
        ]);
 
        $data->update($request->all());
 
        return response()->json($data, 200);
    }
 
    // DELETE /authors/{id}
    public function destroy($id)
    {
        $data = Author::find($id);
 
        if (!$data) {
            return response()->json(['message' => 'Author not found'], 404);
        }
 
        $data->delete();
 
        return response()->json(['message' => 'Author deleted'], 200);
    }
}
