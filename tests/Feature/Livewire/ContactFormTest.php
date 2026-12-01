<?php

namespace Tests\Feature\Livewire;

use App\Livewire\ContactForm;
use App\Mail\ContactInquiry;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    public function test_contact_page_renders_the_livewire_form(): void
    {
        $response = $this->get('/contact');

        $response->assertOk();
        $response->assertSee('wire:submit="submit"', false);
        $response->assertSee('name="message"', false);
    }

    public function test_required_fields_must_be_provided(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->call('submit')
            ->assertHasErrors([
                'name' => 'required',
                'email' => 'required',
                'message' => 'required',
            ])
            ->assertSee('Please enter your name.')
            ->assertSee('Please enter your email address.')
            ->assertSee('Please enter a message.');

        Mail::assertNothingSent();
    }

    public function test_email_must_be_valid(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->set('name', 'Ada Lovelace')
            ->set('email', 'not-an-email')
            ->set('message', 'Please contact me.')
            ->call('submit')
            ->assertHasErrors(['email' => 'email'])
            ->assertSee('Please enter a valid email address.');

        Mail::assertNothingSent();
    }

    public function test_fields_must_not_exceed_their_maximum_lengths(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->set('name', str_repeat('n', 256))
            ->set('company', str_repeat('c', 256))
            ->set('email', 'ada@example.com')
            ->set('phone', str_repeat('1', 31))
            ->set('message', str_repeat('m', 5001))
            ->call('submit')
            ->assertHasErrors([
                'name' => 'max:255',
                'company' => 'max:255',
                'phone' => 'max:30',
                'message' => 'max:5000',
            ]);

        Mail::assertNothingSent();
    }

    public function test_valid_submission_emails_the_inquiry_and_shows_confirmation(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->set('name', 'Ada Lovelace')
            ->set('company', 'Analytical Engines')
            ->set('email', 'ada@example.com')
            ->set('phone', '+1 555 0100')
            ->set('message', 'Please contact me about your services.')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSee('Thank you for your inquiry. We will be in touch soon.');

        Mail::assertSent(ContactInquiry::class, function (ContactInquiry $mail): bool {
            return $mail->hasTo('info@wi2will.com')
                && $mail->hasReplyTo('ada@example.com')
                && $mail->name === 'Ada Lovelace'
                && $mail->company === 'Analytical Engines'
                && $mail->phone === '+1 555 0100'
                && $mail->inquiryMessage === 'Please contact me about your services.';
        });
    }

    public function test_contact_inquiry_escapes_user_provided_content(): void
    {
        $mail = new ContactInquiry(
            name: '<script>alert("name")</script>',
            email: 'ada@example.com',
            company: null,
            phone: null,
            inquiryMessage: '<script>alert("message")</script>',
        );

        $content = $mail->render();

        $this->assertStringContainsString('&lt;script&gt;', $content);
        $this->assertStringNotContainsString('<script>alert(', $content);
    }
}
