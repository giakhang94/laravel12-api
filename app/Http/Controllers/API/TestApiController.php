<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Mockery\Matcher\Any;

class TestApiController extends Controller
{
    public function test():string {
        return 'hello, API Works';
    }

    public function test2(): string {
        return 'hello, Test 2 works';
    }

    public function testPost(Request $request) {
        $tao = $request->all();
   

        return response()->json(data:['tao'=>$tao]);
    }
}
