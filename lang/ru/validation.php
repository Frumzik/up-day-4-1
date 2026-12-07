<?php

return [
    'after_or_equal' => 'Поле «:attribute» должно быть не раньше сегодняшнего дня.',
    'date' => 'Поле «:attribute» должно быть датой.',
    'email' => 'Поле «:attribute» должно быть корректным адресом электронной почты.',
    'enum' => 'Выбрано недопустимое значение поля «:attribute».',
    'exists' => 'Выбрано недопустимое значение поля «:attribute».',
    'integer' => 'Поле «:attribute» должно быть числом.',
    'max' => ['string' => 'Поле «:attribute» не должно превышать :max символов.'],
    'min' => ['string' => 'Поле «:attribute» должно содержать минимум :min символов.'],
    'regex' => 'Поле «:attribute» имеет неверный формат.',
    'required' => 'Поле «:attribute» обязательно для заполнения.',
    'string' => 'Поле «:attribute» должно быть строкой.',
    'unique' => 'Такой :attribute уже занят.',

    'attributes' => [
        'login' => 'логин',
        'password' => 'пароль',
        'full_name' => 'ФИО',
        'phone' => 'телефон',
        'email' => 'e-mail',
        'course_id' => 'курс',
        'start_date' => 'дата начала обучения',
        'payment_method' => 'способ оплаты',
        'review' => 'отзыв',
        'status' => 'статус',
    ],
];
