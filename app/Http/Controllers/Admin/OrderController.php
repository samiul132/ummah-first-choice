<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use File;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Order::with('items')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $confirmUrl = url('admin/order/'.$row->id.'/confirm');

                    $btn = '
                    <div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                        <div class="btn-group" role="group">
                            <button id="btnGroupVerticalDrop2" type="button" class="btn btn-primary dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Action <i class="mdi mdi-chevron-down"></i>
                            </button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop2">
                                <a class="dropdown-item" href="'.url('admin/order/'.$row->id.'/view').'">View</a>
                                <a class="dropdown-item" href="'.url('admin/order/'.$row->id.'/edit').'">Edit</a>
                                <a class="dropdown-item delete-row" href="'.url('admin/order/'.$row->id).'">Delete</a>';

                    if ($row->status !== 'Confirmed') {
                        $btn .= '
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-success fw-bold confirm-order" href="'.$confirmUrl.'">
                                    <i class="mdi mdi-check-circle-outline"></i> Confirm
                                </a>';
                    }

                    $btn .= '
                            </div>
                        </div>
                    </div>';

                    return $btn;
                })
                ->addColumn('order_items', function($row){
                    $html = '';
                    $count = 0; 
                    foreach ($row->items as $item) {
                        $count++;
                        if ($count > 1) { 
                            $html .= '<div><em>...more</em></div>';
                            break;
                        }
                        $html .= '<div><strong>'.$item->product_name.'</strong> ('.$item->color.', '.$item->size.') - '.$item->quantity.' pcs</div>';
                    }
                    return $html ?: '<em>No items</em>';
                })
                ->editColumn('created_at', function($row){
                    return \Carbon\Carbon::parse($row->created_at)
                        ->setTimezone('Asia/Dhaka')
                        ->format('d M Y, h:i A'); 
                })
                ->rawColumns(['action', 'order_items'])
                ->make(true);
        }

        return view('admin.order.index');
    }

    public function confirm($id)
    {
        $order = Order::with('items')->findOrFail($id);

        if ($order->status === 'Confirmed') {
            return redirect()->back()->with('info', 'Order is already confirmed!');
        }

        $order->status = 'Confirmed';
        $order->paid_amount = $order->total;
        $order->due_amount = 0;
        $order->save();

        foreach ($order->items as $item) {
            $variant = \App\Models\ProductVariant::where('product_id', $item->product_id)
                ->whereRaw('LOWER(color) LIKE ?', ['%' . strtolower($item->color) . '%'])
                ->whereRaw('LOWER(size) LIKE ?', ['%' . strtolower($item->size) . '%'])
                ->first();

            if ($variant) {
                $variant->stock = max(0, $variant->stock - $item->quantity);
                $variant->save();
            }
        }

        return redirect()->back()->with('success', 'Order confirmed and stock updated successfully!');
    }



    public function view($id)
    {
        $data['order'] = Order::with('items')->findOrFail($id);
        return view('admin.order.view', $data);
    }


    public function edit($id)
    {
        $data['order'] = Order::findOrFail($id);
        return view('admin.order.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $order = Order::with('items')->findOrFail($id);

        $request->validate([
            'status' => 'required|string',
            'delivery_status' => 'required|string',
            'payment_status' => 'required|string',
        ]);

        $oldStatus = $order->status; 

        $order->status = $request->status;
        $order->delivery_status = $request->delivery_status;
        $order->payment_status = $request->payment_status;

        if ($request->status === 'Confirmed') {
            $order->due_amount = 0;
            $order->paid_amount = $order->total;
        }

        if ($request->delivery_status === 'delivered') {
            $order->paid_amount = $order->total;
        }

        $order->save();

        /**
         * ✅ যদি Confirm হয় → stock কমাবে
         */
        if ($request->status === 'Confirmed' && $oldStatus !== 'Confirmed') {
            foreach ($order->items as $item) {
                $variant = \App\Models\ProductVariant::where('product_id', $item->product_id)
                    ->whereRaw('LOWER(color) LIKE ?', ['%' . strtolower($item->color) . '%'])
                    ->whereRaw('LOWER(size) LIKE ?', ['%' . strtolower($item->size) . '%'])
                    ->first();

                if ($variant) {
                    $variant->stock = max(0, $variant->stock - $item->quantity);
                    $variant->save();
                }
            }
        }

        /**
         * ✅ যদি Cancel হয় → stock ফেরত দেবে
         */
        if ($request->status === 'Cancelled' && $oldStatus !== 'Cancelled') {
            foreach ($order->items as $item) {
                $variant = \App\Models\ProductVariant::where('product_id', $item->product_id)
                    ->whereRaw('LOWER(color) LIKE ?', ['%' . strtolower($item->color) . '%'])
                    ->whereRaw('LOWER(size) LIKE ?', ['%' . strtolower($item->size) . '%'])
                    ->first();

                if ($variant) {
                    $variant->stock += $item->quantity;
                    $variant->save();
                }
            }

            // চাইলে cancel হলে paid amount শূন্য করতে পারো
            $order->paid_amount = 0;
            $order->due_amount = $order->total;
            $order->save();
        }

        return redirect('admin/order')->with('success', 'Order updated successfully!');
    }


}


