@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="contact-form__content">
    <div class="contact-form__header">
        <h2 class="contact-form__title">お問い合わせ</h2>
    </div>
    <form class="form" action="/contacts/confirm" method="post">
        @csrf
        <div class="contact-form__group">
            <span class="form__title">お名前</span>
            <span class="form__fillable">必須</span>
            <input class="form__input" type="text" name="name" placeholder="テスト太郎" required>
        </div>
        <div class="contact-form__group">
            <span class="form__title">メールアドレス</span>
            <span class="form__fillable">必須</span>
            <input class="form__input" type="text" name="email" placeholder="test@example.com" required>
        </div>
        <div class="contact-form__group">
            <span class="form__title">電話番号</span>
            <span class="form__fillable">必須</span>
            <input class="form__input" type="text" name="tell" placeholder="09012345678" required>
        </div>
        <div class="contact-form__group">
            <span class="form__title">お問い合わせ内容</span>
            <span class="form__fillable">必須</span>
            <textarea class="form__textarea" name="content" placeholder="お問い合わせ内容を入力してください。" required></textarea>
        </div>
        <div class="contact-form__button">
            <button class="form__button--post" type="submit">送信</button>
        </div>
    </form>
</div>
@endsection