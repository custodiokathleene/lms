<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Item;
use App\Models\Service;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function dashboard()
    {
        return view('owner.dashboard');
    }

    public function customersManagement()
    {
        return view('owner.customers-management');
    }

    public function servicesManagement()
    {
        return view('owner.services-management');
    }

    public function ordersManagement()
    {
        $services = Service::all();
        $customers = Customer::all();
        $items = Item::all();
        return view('owner.orders-management', compact('services', 'customers', 'items'));
    }

    public function itemManagement()
    {
        return view('owner.item-management');
    }

    public function salesReport()
    {
        return view('owner.sales-report');
    }
}
