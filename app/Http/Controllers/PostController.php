<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Post;
use Exception;
use DataTables;
use Illuminate\Support\Facades\Log;
class PostController extends Controller
{
    // Show All Posts
    public function index(Request $request)
    {
          if ($request->ajax()) {
             $fetch_posts = Post::with('author');
            return Datatables::of( $fetch_posts)
                ->addIndexColumn()
                 ->addColumn('user_id', function (Post $post) {
                    return $post->author->name ?? 'N/A';
                })
                ->addColumn('action', function(Post $post){
                    $viewroute   = route('post.show', $post->id);
                    $editroute = route('post.edit', $post->id);
                    $deleteroute = route('post.destroy', $post->id);
                    return view('partials.action_buttons',compact('viewroute','editroute','deleteroute'))->render();
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('post.showpost'); 
    }

    // Single Post
    public function show($id)
    {
        try {
            $post = Post::with('author')->findOrFail($id);
            return view('post.singlepost', compact('post'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    //Add Post
    public function addPost()
    {
        return view('post.addpost');
    }

    // Store Post
    public function storePost(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string'
        ]);
        try{
          Post::create(['title'=> $request->title , 'content' => $request->content , 'user_id' => 1]);
            return redirect()->route('allpost')->with('success','Post Create Successfully');
        }catch(Exception $e)
        {
            Log::error('Post store error: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
            return redirect()->back()->with('error', 'Something went wrong while store the post.');
        }
    }
    // Edit Post
    public function editPost(int $id)
    {
        try{
             $post = Post::with('author')->findOrFail($id);
             return view('post.editpost', compact('post'));
        }catch(Exception $e)
        {
         // Log full technical details for debugging
        Log::error('Post show error: ' . $e->getMessage(), [
            'post_id' => $id,
            'trace' => $e->getTraceAsString()
        ]);
        // Show user-friendly session message
        return redirect()->back()->with('error', 'Something went wrong while fetching the post.');
        }
    }
    // Update Post
    public function updatePost(Request $request, int $id)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
        ]);
        try {
            $post = Post::findOrFail($id);
            $post->update([
                'title' => $request->title,
                'content' => $request->content,
            ]);
            return redirect()->route('allpost')->with('success', 'Post updated successfully!');
        } catch (Exception $e) {
            // Log full error details (for developer)
            Log::error('Error updating post: ' . $e->getMessage(), [
                'post_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);
            // Show simple message to user
            return redirect()->back()->with('error', 'Something went wrong while updating the post.');
        }
    }
    // Delete Post
    public function destroyPost($id)
    {
        try {
            $post = Post::findOrFail($id);
            $post->delete();
            return redirect()->back()->with('success', 'Post deleted successfully!');
        } catch (Exception $e) {
               // Log full error details (for developer)
            Log::error('Error deleting post: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            // Show simple message to user
            return redirect()->back()->with('error', 'Error deleting post: ' . $e->getMessage());
        }
    }
}
