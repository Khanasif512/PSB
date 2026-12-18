<?php

it('renders the PSB contact experience and message form', function () {
    $this->get(route('contact.page'))
        ->assertOk()
        ->assertSee('Say hello,')
        ->assertSee('get a pass.')
        ->assertSee('PSB message desk')
        ->assertSee('name="phone"', false)
        ->assertSee('Skip phone')
        ->assertSee('Partnership &amp; sponsorship', false);
});

it('accepts a contact enquiry without a phone number and stores a long message', function () {
    $message = rtrim(str_repeat('Please connect me with the PSB team. ', 20));

    $this->from(route('contact.page'))
        ->post(route('contact.store'), [
            'name' => 'Ayesha Rahman',
            'email' => 'ayesha@example.test',
            'phone' => '',
            'subject' => 'Partnership & sponsorship',
            'message' => $message,
        ])
        ->assertRedirect(route('contact.page'))
        ->assertSessionHas('success', 'Message sent');

    $this->assertDatabaseHas('contacts', [
        'name' => 'Ayesha Rahman',
        'email' => 'ayesha@example.test',
        'phone' => null,
        'subject' => 'Partnership & sponsorship',
        'message' => $message,
    ]);
});

it('validates contact email addresses', function () {
    $this->from(route('contact.page'))
        ->post(route('contact.store'), [
            'name' => 'Ayesha Rahman',
            'email' => 'not-an-email',
            'phone' => '',
            'subject' => 'General enquiry',
            'message' => 'Please get in touch.',
        ])
        ->assertRedirect(route('contact.page'))
        ->assertSessionHasErrors('email');

    $this->assertDatabaseCount('contacts', 0);
});
