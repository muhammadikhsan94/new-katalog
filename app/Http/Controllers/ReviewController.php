<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //store image
        $date = Carbon::now()->format('Ymd_His');
        $image = $request->file('review_photo');
        $imgUrl = null;
        if(!empty($image)) {
            $extension = $image->getClientOriginalExtension();
            $newName = "IMG_$date.$extension";
            $image->storePubliclyAs('images/review', $newName, 'public');
            $imgUrl = "/storage/images/review/{$newName}";
        }

        for($i=0; $i < count($request->item_id); $i++) {
            $data = new Review();
            $data->order_id = $request->order_id;
            $data->item_id = $request->item_id[$i];
            $data->creator_id = auth()->user()->id;
            $data->review = $request->review[$i];
            $data->rating = $request->rating[$i];
            $data->photo_url = $imgUrl;
            $data->save();

            $review = \App\Models\Review::where('soft_delete',0)->where('item_id',$request->item_id[$i]);

            $item = \App\Models\Item::findOrFail($request->item_id[$i]);
            $item->reviewer += 1;
            $item->rating = $review->sum('rating') / $review->count();
            $item->save();
        }

        session()->flash('success', 'Berhasil membuat review!');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function show(Review $review)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function edit(Review $review)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Review $review)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function destroy(Review $review)
    {
        //
    }
}
