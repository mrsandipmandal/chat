<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\game;
use Illuminate\Support\Facades\DB;
use App\Helpers\Helper;


class SetupController extends Controller
{

    /* Game Entry */

     public function Game_Entry(Request $request)
    {
        $page_title = "Game Entry";
        $menus = session()->get("menu");
        $data = compact('page_title', 'menus');
        return view('admin.game')->with($data);
    }

     public function Game_Entrys(Request $request)
    {
        //return $request;
        // Validate the input data
        $request->validate([
            'nm' => 'required|string|max:255',
            'rule' => 'nullable|string|max:255',
        ]);

        $eby = session()->get("username");

        // Start database transaction
        DB::beginTransaction();
        try {
            $err = false;
            $msg = '';
            $gameExist = game::where('nm', $request->nm)->count();

            if ($gameExist > 0) {
                $err = true;
                $msg = 'Game already exists!';
            }
            if ($err == false) {
                if ($request->id > 0) {
                    $game = game::find($request->sl);
                    $msg = 'Game updated successfully!';
                } else {
                    $game = new game();
                    $msg = 'Game created successfully!';
                }

                $game->nm = $request->nm;
                $game->rule = $request->rule;
                $game->eby = $eby;
                $game->save();

                // Commit transaction after successful save
                DB::commit();
                Session::flash('game_entry_typ', 'success');
                Session::flash('game_entry_message', $msg);
                 return back()->withSuccess('Created Successfully!');
            } else {
                Session::flash('game_entry_typ', 'warning');
                Session::flash('game_entry_message', $msg);
                 return back()->withSuccess('Created Successfully!');
            }

        } catch (\Exception $e) {
            // Rollback the transaction if any error occurs
            DB::rollback();
            // Return error message
            return back()->withErrors('Game creation failed. Please try again.');
        }
    }


}
