<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Rules\Username;

class UserController extends Controller
{    
     /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(): View
    {
        return view('form');
    }

     /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request): RedirectResponse
    {
        $minWords = 3;
        $maxWords = 8;

        $validatedData = $request->validate([
                'username'=>['required', 'string', new Username(5,true)], 
                'description' => [
                    'required',
                    function (string $attribute, mixed $value, \Closure $fail) use ($minWords, $maxWords) {
                        $count = str_word_count(trim((string) $value));
                        if ($count < $minWords || $count > $maxWords) {
                            $fail("The {$attribute} must be between {$minWords} and {$maxWords} words.");
                        }
                    },
                ],
                
            ]);

                 
            
        return back()->with('success', 'User created successfully.');
    }
}
