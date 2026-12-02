@extends('layouts.app')

@section('title', 'Basketcap')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Basketcap</h1>
        <p>Basketcap sets a grocery cap for a week and records the shop total against it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Groceries</a>
        </div>
        <ul><li><strong>Week of</strong> — stored on each Grocery Budget record.</li><li><strong>Cap</strong> — stored on each Grocery Budget record.</li><li><strong>Shop total</strong> — stored on each Grocery Budget record.</li><li><strong>Store</strong> — stored on each Grocery Budget record.</li><li><strong>Over cap</strong> — stored on each Grocery Budget record.</li></ul>
    </div>
</section>
@endsection
