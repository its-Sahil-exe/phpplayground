<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;
use DB;
use Session;

class ProductController extends Controller
{
    public function category(Request $req)
    {
        //dd($req->search_query);
        $search_query = $req->search_query;
        $categories = DB::table('categories')
        ->where('c_name', 'like','%'.$req->search_query.'%')
        ->orderBy('c_name')->get();      

        return view('category.category', compact('categories','search_query'));
    }

    public function getCategoryMenu()
    {
        $category = DB::table('categories')->select('id', 'c_name')->get();
        return response()->json($category);
    }

    public function addcategory(Request $req)
    {
       $validated = $req->validate([
            'c_name' =>  'required|min:3|max:15|unique:categories',
            'c_image' => 'required'

        ]);        
        $c_name = trim($req->c_name);
        $ch_count = DB::table('categories')->where('c_name', $c_name)->count();      
       
        if($ch_count>0)
        {
            Session::put('message', 'Category already exists');
        }
        else
        {
            $filename = '';
            if($req->hasfile('c_image'))
            {        
                $destinationPath = public_path('uploads');     
                $ext = $req->file('c_image')->getClientOriginalExtension(); 
                $filename = Str::random(16).'.'.$ext;
                $req->file('c_image')->move($destinationPath, $filename);                
            }
            else
            {
                $filename = '';
            }
        
            DB::table('categories')->insert([
                'c_name' => $c_name,
                'c_image' => 'uploads/'.$filename
            ]);
            Session::flash('message', 'Category added successfully.');
        }
            
       
        return redirect()->to('category');
        
    }
    public function viewcategory($p_id)
    {        
        $category = DB::table('categories')->where('id', $p_id)->first();
        if($category)
            {
                return view('category.view_category', compact('category'));
            }
                return redirect('/category');
    }
    public function allProducts()
    {
        $categories = DB::table('categories')->get();
        $products = DB::table('products')->get();
        dd($products );
        return view('category.allProducts', compact('categories','products'));
    }
    public function editcategory($p_id)
    {
        $category = DB::table('categories')->where('id', $p_id)->first();
        if($category)
        {
            return view('category.editcategory', compact('category'));
        }
        return redirect('/category');
    }
    public function delete($id)
    {
        Category::destroy($id);

        return back();
    }

    public function updatecategory(Request $req)
    {

        $filename = '';
        if($req->hasfile('c_image'))
        {        
            $destinationPath = public_path('uploads');     
            $ext = $req->file('c_image')->getClientOriginalExtension(); 
            $filename = Str::random(16).'.'.$ext;
            $req->file('c_image')->move($destinationPath, $filename);                
        }
        else
        {
            $filename = '';
        }
        $update_array = [];
        $update_array['c_name'] = $req->c_name;
        if($filename != '')
        {
            $update_array['c_image'] = 'uploads/'.$filename;
        }
        //dd($update_array); 
        DB::table('categories')->where('id', $req->id)->update($update_array);
        return redirect()->to('category');
        return redirect('/category');
        return redirect()->route('category');
    }
    public function Product(Request $request)
{
    $search_query = $request->search_query ?? '';

    $products = DB::table('products')
        ->where('product_name', 'like', '%' . $search_query . '%')
        ->orderBy('product_name')
        ->get();

    return view('category.products', compact('products', 'search_query'));
}
    public function addProduct(Request $request)
        {
            $validated = $request->validate([
                'P_name' => 'required|string|min:3|max:15|unique:products,P_name',
                'P_image' => 'required|image',
                'P_price' => 'required|numeric',
                'P_description' => 'required|string|max:200',
            ]);

            $P_name = trim($validated['P_name']);
            $filename = Str::random(16).'.'.$request->file('P_image')->getClientOriginalExtension();
            $request->file('P_image')->move(public_path('uploads'), $filename);

            DB::table('products')->insert([
                'P_name' => $P_name,
                'P_image' => 'uploads/'.$filename,
                'P_price' => $validated['P_price'],
                'P_description' => $validated['P_description'],
            ]);

            Session::flash('message', 'Product added successfully.');

            return redirect()->to('product');
        }
        
    
}

