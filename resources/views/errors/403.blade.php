@extends('errors.layout')

@section('code', '403')
@section('title', 'Access denied')
@section('message', $exception->getMessage() ?: 'Your account does not have permission to open this page.')
