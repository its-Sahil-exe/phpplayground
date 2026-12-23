<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Product;
use DB;
use Session;
use Auth;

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
        return view('Product.allProducts', compact('categories','products'));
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

    return view('Product.products', compact('products', 'search_query'));
}
    public function addProduct(Request $request)
        {
            $validated = $request->validate([
                'product_name' => 'required|string|min:3|max:15|unique:products,product_name',
                'product_image' => 'required|image',
                'product_price' => 'required|numeric',
                'product_description' => 'required|string|max:200',
            ]);

            $product_name = trim($validated['product_name']);
            $filename = Str::random(16).'.'.$request->file('product_image')->getClientOriginalExtension();
            $request->file('product_image')->move(public_path('uploads'), $filename);

            DB::table('products')->insert([
                'product_name' => $product_name,
                'product_image' => 'uploads/'.$filename,
                'product_price' => $validated['product_price'],
                'product_description' => $validated['product_description'],
                'product_code' => '',
                'product_color' => '',
                'product_size' => '',
                'product_quantity' => 1,
                'discount_price' => 0,
                'extras' => '',
                'created_at' => date('Y-m-d H:i:s'),
                'uploaded_by' => Auth::user()->id,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            Session::flash('message', 'Product added successfully.');

            return redirect()->to('product');
        }
     
    public function editProduct($id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        if (!$product) {
            return redirect()->route('product');
        }

        return view('Product.editProduct', compact('product'));
    }
    public function deleteProduct($id)
    {
        Product::destroy($id);

        return back();
    }
    
    public function updateProduct(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|min:3|max:15|unique:products,product_name,' . $request->id,
            'product_image' => 'nullable|image',
            'product_price' => 'required|numeric',
            'product_description' => 'required|string|max:200',
        ]);

        $update_array = [
            'product_name' => trim($validated['product_name']),
            'product_price' => $validated['product_price'],
            'product_description' => $validated['product_description'],
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($request->hasFile('product_image')) {
            $filename = Str::random(16) . '.' . $request->file('product_image')->getClientOriginalExtension();
            $request->file('product_image')->move(public_path('uploads'), $filename);
            $update_array['product_image'] = 'uploads/' . $filename;
        }

        DB::table('products')->where('id', $request->id)->update($update_array);

        Session::flash('message', 'Product updated successfully.');

        return redirect()->to('product');
    }
}

