<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use App\Models\Story;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    private $post;
    private $user;
    private $story;

    public function __construct(Post $post, User $user, Story $story)
    {
        $this->post = $post;
        $this->user = $user;
        $this->story =$story;
    }
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $home_posts = $this->getHomePosts();
        $suggested_users = $this->getSuggestedUsers();
        
        $user_ids = Auth::user()->following->pluck('following_id')->push(Auth::user()->id);

        $all_stories =$this->story->whereIn('user_id', $user_ids)->where('created_at', '>=', now()->subDay())->latest()->get();

        return view('users.home')->with('home_posts', $home_posts)->with('suggested_users', $suggested_users)->with('all_stories', $all_stories);
    }

    // get the posts of the users that the auth user is following
    public function getHomePosts()
    {
        $all_posts = $this->post->latest()->get();
        $home_posts = [];

        foreach($all_posts as $post)
        {
            if($post->user->isFollowed() || $post->user->id === Auth::user()->id)// ||はorと同じ
            {
                $home_posts[] = $post;
            }
            //自分と自分がフォローしている人のpostを表示するという意味
        }

        return $home_posts;
    }

    // this function will get the users that auth user is not following
    private function getSuggestedUsers()
    {
        $all_users = $this->user->all()->except(Auth::user()->id);
        $suggested_users = [];

        foreach($all_users as $user)
        {
            if(!$user->isFollowed())
            {
                $suggested_users[] = $user;
            }
        }
        return $suggested_users;
    }

    public function search(Request $request)
    {
        $users = $this->user->where('name', 'like', '%' .$request->search. '%')->get();//
        return view('users.search')->with('users', $users)->with('search', $request->search);
    }
}