<?php

namespace App\Http\Controllers;

use App\Http\Resources\IdeaResource;
use App\Models\Idea;
use Dotenv\Parser\Value;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        return IdeaResource::collection(Idea::get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      
        
       if(!Auth::user()){
            return response()->json([
                "status"=>"fail create",
                "messeage"=>"login to store"

            ],422);
        }

        $content=Validator::make($request->all(),[
            "content"=>"required|min:3",
            


        ]);
        if($content->fails()){
            return response()->json([
            "status"=>"fail store",
            "errors"=>$content->errors()
            ]);
        }
        $data=$content->validated();
       Idea::create([
            "content"=>$data['content'],
            "user_id"=>Auth::user()->id
        ]);
        return response()->json([
         "status"=>"success",
         "user"=>Auth::user()->id,
         
        ],201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //$data=Idea::where("id",$id)->firstOrFail();
        $data=Idea::find($id);
        if(!$data){
            return response()->json([
             "status"=>"fail search",
             "messeage"=>"the item isnot at database"
            ],422);
        }

        return response()->json([
            "status"=>"success",
            "content_of_post"=>new IdeaResource($data),
            
                               
             
        ],200);
       
        
         

        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
      $idea=Idea::find($id);
      if(!$idea){
          return response()->json([
             "status"=>"fail search",
             "messeage"=>"the item isnot at database"
            ],422);
      }
      $validate=Validator::make($request->all(),[
                "content"=>"required|min:3"
      ]);
      if($validate->fails()){
        return response()->json([
             "status"=>"fail update of idea",
             "errors"=>$validate->errors()
        ],422);
      }
       $validate=$validate->validated();
       $idea->content=$validate['content'];
       $idea->save();
       return response()->json([
        "status"=>"success",
        "idea "=>[
            "is update"=>true,
            "content"=>new IdeaResource($idea)
        ]

       ],201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $idea=Idea::find($id);
        if(!$idea){
          return response()->json([
             "status"=>"fail search",
             "messeage"=>"the item isnot at database"
            ],422);
        }
        $user=$idea->user;
        $idea->delete();
        return response()->json([
              "status"=>'success',
              "messeage"=>"idea  deleted",
              "user"=>$user
        ],200);
    }
}
