@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
@endsection

@section('content')
<div class="confirm-content">
    <div class="confirm-content__title">
        <h1 class="confirm-content__title">お問い合わせ内容確認</h1>
    </div>
    <table class="confirm-table">
        <tr class="confirm-table__row">
            <th class="confirm-table__header">お名前</th>
            <td class="confirm-table__data">{{ $contact['name'] }}</td>
        </tr>
        <tr class="confirm-table__row">
            <th class="confirm-table__header">メールアドレス</th>
            <td class="confirm-table__data">{{ $contact['email'] }}</td>
        </tr>
        <tr class="confirm-table__row">
            <th class="confirm-table__header">電話番号</th>
            <td class="confirm-table__data">{{ $contact['tell'] }}</td>
        </tr>
        <tr class="confirm-table__row">
            <th class="confirm-table__header">お問い合わせ内容</th>
            <td class="confirm-table__data confirm-table__data--content">{{ $contact['content'] }}</td>
        </tr>
        </table>
        <div class="confirm-content__form">
            <form class="form" action="/" method="get">
                <div class="form__button">
                    <button type="submit">戻る</button>
                </div>
            </form>

            <form class="form" action="/contacts" method="post">
                @csrf
                <input type="hidden" name="name" value="{{ $contact['name'] }}">
                <input type="hidden" name="email" value="{{ $contact['email'] }}">
                <input type="hidden" name="tell" value="{{ $contact['tell'] }}">
                <input type="hidden" name="content" value="{{ $contact['content'] }}">
                <div class="form__button">
                    <button type="submit">送信</button>
                </div>
            </form>

        </div>

</div>

@endsection