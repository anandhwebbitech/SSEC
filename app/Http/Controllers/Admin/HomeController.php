<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Newsandevent;
use App\Models\Popup;
use Illuminate\Support\Facades\Mail;
use App\Models\EventImage;





use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class HomeController extends Controller
{
    public function index()
    {
        
        $newsCount = Newsandevent::where('status',1)->count();
        $blogs = Blog::where('status',1)->count();
        $popups = Popup::where('status',1)->count();


        $metrics = [
            'news_count'    =>$newsCount,
            'blog_count'   =>$blogs,
            'popup_count'  =>$popups
        ];

        return view('admin.dashboard', compact('metrics'));
    }
  public function getNewsData()
    {
        $data = Newsandevent::with('images')->latest()->get();
        // dd($data);
        return DataTables::of($data)
            ->addColumn('action', function($row){
                $editBtn = '<button class="btn btn-warning btn-sm editBtn" 
                                data-id="'.$row->id.'" 
                                data-title="'.$row->title.'" 
                                data-description="'.$row->description.'" 
                                data-eventdate="'.$row->event_date.'" 
                                data-status="'.$row->status.'" 
                                data-image="'.$row->image.'">
                                Edit
                            </button>';
                $deleteBtn = '<form action="'.route('admin.newsdelete', $row->id).'" 
                                method="POST" style="display:inline-block;">
                                    '.csrf_field().method_field("DELETE").'
                                    <button class="btn btn-danger btn-sm">Delete</button>
                            </form>';
                $viewBtn = '<button class="btn btn-info btn-sm viewImagesBtn"
                    data-id="'.$row->id.'">
                    View Images
                </button>';

                return $editBtn.' '.$deleteBtn.' '.$viewBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function BannerForm(){
        return view('admin.newsandevent');    
    }

    public function NewsStore(Request $request)
    {
        // Validate the request
        $request->validate([
            'title' => 'nullable|string',
            'image' => 'required|image|max:20480', // Max 20MB
            'eventdate' => 'required|date',
            'description' => 'nullable|string',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');

            // Get original extension and normalize to lowercase
            $extension = strtolower($file->getClientOriginalExtension());

            // Generate unique filename
            $imageName = time() . '.' . $extension;

            // Move file to uploads folder
            $file->move(public_path('uploads/events'), $imageName);
        } else {
            $imageName = null;
        }

        if ($request->hasFile('event_images')) {
            foreach ($request->file('event_images') as $file) {
                // store each file as needed
                $path = $file->store('event_images', 'public');

                // save to DB if required
            }
        }

        // Save record to database
        $news = Newsandevent::create([
            'title' => $request->title,
            'image' => $imageName,
            'event_date' => $request->eventdate,
            'description' => $request->description,
            'status' => 1
        ]);
        // Save additional event images (if uploaded)
        if ($request->hasFile('event_images')) {

            foreach ($request->file('event_images') as $file) {

                $name = uniqid() . '.' . strtolower($file->getClientOriginalExtension());
                $file->move(public_path('uploads/event_images'), $name);

                // 👇 Save into event images table
                EventImage::create([
                    'newsandevent_id' => $news->id,
                    'image' => $name,
                ]);
            }
        }

        return redirect()->route('admin.newsandevent')
            ->with('success', 'News and Events Added Successfully');
    }
    
    public function NewsUpdate(Request $request, $id)
    {
        $news = Newsandevent::findOrFail($id);
        $imageName = $news->image;

        // Handle image upload
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/events'), $imageName);
        }

        // Ensure status is stored as integer (0 or 1)
        $status = $request->status == '1' ? 1 : 0;
        $news->update([
            'title' => $request->title,
            'status' => $status,
            'image' => $imageName,
            'description' => $request->editdescription,
        ]);
        // --- SAVE NEW EVENT IMAGES (optional) ---
        if ($request->hasFile('edit_event_images')) {

            foreach ($request->file('edit_event_images') as $file) {

                $name = uniqid() . '.' . strtolower($file->getClientOriginalExtension());
                $file->move(public_path('uploads/event_images'), $name);

                EventImage::create([
                    'newsandevent_id' => $news->id,
                    'image'           => $name,
                ]);
            }
        }

        return redirect()->route('admin.newsandevent')->with('success', 'News updated successfully');
    }
    public function NewsDestroy($id)
    {
        $events = Newsandevent::findOrFail($id);
        // Delete the image file if it exists
        $imagePath = public_path('uploads/events/' . $events->image);
        if (file_exists($imagePath) && !empty($events->image)) {
            unlink($imagePath);
        }
        $events->delete();

        return redirect()->route('admin.newsandevent')->with('success', 'News deleted successfully');
    }
    


    // Blog's
    public function BlogForm(){
        return view('admin.blogs');    
    }
    public function BlogStore(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string',
            'image' => 'required|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('uploads/blogs'), $imageName);

        $news = Blog::create([
            'title' => $request->title,
            'image' => $imageName,
            'description' => $request->description,
            'status' => 1
        ]);

        return redirect()->route('admin.blogs')
            ->with('success', 'Blogs Added Successfully');
    }
    public function BlogUpdate(Request $request, $id)
    {
        $news = Blog::findOrFail($id);
        $imageName = $news->image;

        // Handle image upload
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/blogs'), $imageName);
        }

        // Ensure status is stored as integer (0 or 1)
        $status = $request->status == '1' ? 1 : 0;
        $news->update([
            'title' => $request->title,
            'status' => $status,
            'image' => $imageName,
            'description' => $request->editdescription,
        ]);

        return redirect()->route('admin.blogs')->with('success', 'Blog updated successfully');
    }
    public function BlogDestroy($id)
    {
        $blog = Blog::findOrFail($id);
        $imagePath = public_path('uploads/blogs/' . $blog->image);
        if (file_exists($imagePath) && !empty($blog->image)) {
            unlink($imagePath);
        }
        $blog->delete();

        return redirect()->route('admin.blogs')->with('success', 'Blog deleted successfully');
    }
    public function getBlogData()
    {
        $data = Blog::latest()->get();
        // dd($data);
        return DataTables::of($data)
            ->addColumn('action', function($row){
                $editBtn = '<button class="btn btn-warning btn-sm editBtn" 
                                data-id="'.$row->id.'" 
                                data-title="'.$row->title.'" 
                                data-description="'.$row->description.'" 
                                data-status="'.$row->status.'" 
                                data-image="'.$row->image.'">
                                Edit
                            </button>';
                $deleteBtn = '<form action="'.route('admin.blogdelete', $row->id).'" 
                                method="POST" style="display:inline-block;">
                                    '.csrf_field().method_field("DELETE").'
                                    <button class="btn btn-danger btn-sm">Delete</button>
                            </form>';

                return $editBtn . " " . $deleteBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    
    public function PopupForm(){
        return view('admin.popup');
    }
    public function PopupStore(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string',
            'image' => 'required|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('uploads/popup'), $imageName);

        $news = Popup::create([
            'title' => $request->title,
            'image' => $imageName,
            'description' => $request->description,
            'status' => 1
        ]);

        return redirect()->route('admin.popup')
            ->with('success', 'PopUp Added Successfully');
    }

    public function PopupUpdate(Request $request, $id)
    {
        $news = Popup::findOrFail($id);
        $imageName = $news->image;

        // Handle image upload
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/popup'), $imageName);
        }

        // Ensure status is stored as integer (0 or 1)
        $status = $request->status == '1' ? 1 : 0;
        $news->update([
            'title' => $request->title,
            'status' => $status,
            'image' => $imageName,
            'description' => $request->editdescription,
        ]);

        return redirect()->route('admin.popup')->with('success', 'Popup updated successfully');
    }
    public function PopupDestroy($id)
    {
        $blog = Popup::findOrFail($id);
        $imagePath = public_path('uploads/popup/' . $blog->image);
        if (file_exists($imagePath) && !empty($blog->image)) {
            unlink($imagePath);
        }
        $blog->delete();

        return redirect()->route('admin.popup')->with('success', 'Pop up deleted successfully');
    }
    public function getPopupData()
    {
        $data = Popup::latest()->get();
        // dd($data);
        return DataTables::of($data)
            ->addColumn('action', function($row){
                $editBtn = '<button class="btn btn-warning btn-sm editBtn" 
                                data-id="'.$row->id.'" 
                                data-title="'.$row->title.'" 
                                data-description="'.$row->description.'" 
                                data-status="'.$row->status.'" 
                                data-image="'.$row->image.'">
                                Edit
                            </button>';
                $deleteBtn = '<form action="'.route('admin.popupdelete', $row->id).'" 
                                method="POST" style="display:inline-block;">
                                    '.csrf_field().method_field("DELETE").'
                                    <button class="btn btn-danger btn-sm">Delete</button>
                            </form>';

                return $editBtn . " " . $deleteBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }
     public function sendApplication(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'fathername' => 'required',
            'dob' => 'required|date',
            'whatsapp' => 'required',
            'community' => 'required',
            'degree' => 'required',
            'program' => 'required',
            'email'     => 'required',
        ]);

        Mail::send('frontend.email', $request->all(), function ($message) {
            $message->to('ceo.sreesakthi@gmail.com')
                    ->subject('New Application Form Submission');
        });

        return response()->json(['success' => true]);
    }
    
    public function getEventImages($id)
    {
        return EventImage::where('newsandevent_id', $id)->get();
    }
    
    public function deleteEventImage($id)
    {
        $img = EventImage::findOrFail($id);
    
        // delete file
        $path = public_path('uploads/event_images/'.$img->image);
        if(file_exists($path)) unlink($path);
    
        $img->delete();
    
        return response()->json(['success' => true]);
        
    }
}
