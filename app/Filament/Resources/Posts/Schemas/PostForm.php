<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Models\Post;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Textarea::make('lead')
                    ->maxLength(500)
                    ->columnSpanFull(),
                RichEditor::make('content')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('author')
                    ->required()
                    ->maxLength(255),
                Select::make('category')
                    ->options(Post::categories())
                    ->required()
                    ->default('uncategorized'),
                TagsInput::make('tags')
                    ->placeholder('Dodaj tagi...')
                    ->columnSpanFull(),
                Toggle::make('is_published')
                    ->label('Opublikowany')
                    ->default(true),
                FileUpload::make('photo')
                    ->image()
                    ->disk('public')
                    ->directory('posts')
                    ->visibility('public'),
            ]);
    }
}
