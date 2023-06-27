<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ListingController extends Controller
{
    // Show all listings
   public function index() {
    return view('listings.index', [
        'listings' => Listing::latest()->filter(request(['childStatus', 'search']))->paginate(6)
    ]);
   }

    // Show single listing
   public function show(Listing $listing) {
    return view('listings.show', [
        'listing' => $listing
    ]);
   }

    // Show Create Form
    public function create() {
        return view('listings.create');
    } 

    // View Children
    public function adminIndex() {
    return view('listings.adminIndex', [
        'listings' => Listing::latest()->filter(request(['childStatus', 'search']))->paginate(6)
        ]);
    }
  

    //    Dashboard Link
   public function dashboard(Listing $listing) {
    return view ('admin.dashboard', [
        'listing' => $listing
    ]);
   }

    // Store Listing Data
    public function store(Request $request) {
        $formFields = $request->validate([
            'names' => ['required', Rule::unique('listings', 'names')],
            'amountNeeded' => 'required',
            'age' => 'required',
            'dob' => 'required',
            'childStatus' => 'required',
            'childGender' => 'required',
            'childClass' => 'required',
            'childHobbies' => 'required',
            'childProfession' => 'required',
            'childDish' => 'required',
            'contactPersonName' => 'required',
            'contactPersonPhone' => 'required',
            'contactPersonEmail' => 'required',
            'contactPersonRelation' => 'required',
            'childAddress' => 'required',
            'childActive' => 'required',
            'supportLink' => 'required',
            'childStory' =>'required'
        ]);

        if($request->hasFile('childImage')){
            $formFields['childImage'] = $request->file('childImage')->store('Images', 'public');
        }

                $formFields['user_id'] = auth()->id();

        Listing::create($formFields);

        return redirect('/')->with('message', 'Listing created successfully');
    }

    // Show Edit form
    public function edit(Listing $listing) {
       
        return view('listings.edit', ['listing' => $listing]);
    }


      // Update Listing Data
      public function update(Request $request, Listing $listing) {
        $formFields = $request->validate([
            'title' => 'required',
            'company' => ['required',],
            'location' => 'required',
            'website' => 'required',
            'email' => ['required', 'email'],
            'tags' => 'required',
            'description' => 'required'
        ]);

        if($request->hasFile('childImage')){
            $formFields['childImage'] = $request->file('childImage')->store('childImages', 'public');
        }
        

        $listing->update($formFields);

        return back()->with('message', 'Listing updated successfully');
    }

    // Delete Listing
    public function destroy(Listing $listing) {
        $listing->delete();
        return redirect('/')->with('message', 'Listing deleted successfully.');
    }
}
