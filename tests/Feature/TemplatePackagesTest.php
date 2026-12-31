<?php

use App\Ai\Agents\Assistant;
use Illuminate\Filesystem\AwsS3V3Adapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Laravel\Ai\AnonymousAgent;
use Laravel\Ai\Contracts\ConversationStore;
use Laravel\Ai\Messages\UserMessage;
use Laravel\Converse\BotEvents\Message;
use Laravel\Converse\Facades\Converse;
use Laravel\Converse\Thread;
use Laravel\Converse\User as ChatUser;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Tool;

uses(RefreshDatabase::class);

class TemplateStatusTool extends Tool
{
    public function handle(): Response
    {
        return Response::text('The template is ready.');
    }
}

class TemplateStatusServer extends Server
{
    protected array $tools = [
        TemplateStatusTool::class,
    ];
}

test('the AI SDK can resolve its provider and prompt an agent without credentials', function () {
    AnonymousAgent::fake(['The template is ready.']);

    $agent = new AnonymousAgent('You are a helpful assistant.', [], []);
    $response = $agent->prompt('Is the template ready?');

    expect($response->text)->toBe('The template is ready.');

    AnonymousAgent::assertPrompted('Is the template ready?');
});

test('the AI SDK can store conversation messages using the published migrations', function () {
    $store = app(ConversationStore::class);
    $conversationId = $store->storeConversation(null, null, 'Template conversation');
    $store->storeUserMessage($conversationId, null, null, AnonymousAgent::class, new UserMessage('Hello'));

    expect($store->getLatestConversationMessages($conversationId, 10)->first()->content)->toBe('Hello');
});

test('the assistant bot answers chat messages', function () {
    Assistant::fake(['The template is ready.']);
    Converse::get('assistant')->connection('slack');
    $converse = Converse::fake();

    Converse::incoming('assistant', Message::make(
        new Thread('slack', 'C0123456789'),
        'Is the template ready?',
        new ChatUser('U0000001', name: 'Jane'),
        now()->toDateTimeImmutable(),
    )->withMention());

    $converse->assertSent('The template is ready.');
});

test('an MCP server can expose a tool', function () {
    TemplateStatusServer::tool(TemplateStatusTool::class)
        ->assertOk()
        ->assertSee('The template is ready.');
});

test('the S3 filesystem can be created from the configured disk', function () {
    $disk = Storage::build([
        ...config('filesystems.disks.s3'),
        'key' => 'test-key',
        'secret' => 'test-secret',
        'region' => 'us-east-1',
        'bucket' => 'template-test',
    ]);

    expect($disk)->toBeInstanceOf(AwsS3V3Adapter::class)
        ->and($disk->url('example.txt'))->toBe('https://template-test.s3.amazonaws.com/example.txt');
});
