<?php

namespace App\Filament\Resources;

use App\Models\Article;
use App\Models\AiModerationLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;
    protected static ?string $navigationIcon = '📰';
    protected static ?string $navigationLabel = 'Artikel';
    protected static ?string $navigationGroup = 'Konten Berita';
    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationBadge(): ?string
    {
        return (string) Article::published()->aiGenerated()->count();
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }

    // ==============================
    // FORM (Create / Edit)
    // ==============================

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Konten Artikel')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Artikel')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('slug')
                            ->label('URL Slug')
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Forms\Components\RichEditor::make('content')
                            ->label('Isi Artikel')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold', 'italic', 'link', 'bulletList', 'orderedList',
                                'h2', 'h3', 'blockquote', 'redo', 'undo', 'attachFiles',
                            ]),

                        Forms\Components\Textarea::make('excerpt')
                            ->label('Ringkasan')
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Media')
                    ->schema([
                        Forms\Components\TextInput::make('image_url')
                            ->label('URL Gambar Sampul')
                            ->url(),
                        Forms\Components\TextInput::make('image_caption')
                            ->label('Keterangan Gambar')
                            ->maxLength(500),
                        Forms\Components\TextInput::make('source_url')
                            ->label('URL Sumber Asli')
                            ->url(),
                        Forms\Components\TextInput::make('source_name')
                            ->label('Nama Sumber'),
                    ])->columns(2),

                Forms\Components\Section::make('Klasifikasi')
                    ->schema([
                        Forms\Components\Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'draft'          => 'Draft',
                                'pending_review' => 'Menunggu Review',
                                'published'      => 'Diterbitkan',
                                'archived'       => 'Diarsipkan',
                            ])
                            ->default('draft')
                            ->required(),

                        Forms\Components\DateTimePicker::make('published_at')
                            ->label('Tanggal Terbit')
                            ->timezone('Asia/Jakarta'),

                        Forms\Components\Toggle::make('is_breaking')
                            ->label('Breaking News')
                            ->helperText('Tampilkan sebagai berita terkini di ticker'),

                        Forms\Components\Toggle::make('is_featured')
                            ->label('Artikel Unggulan'),
                    ])->columns(2),

                Forms\Components\Section::make('SEO')
                    ->schema([
                        Forms\Components\TextInput::make('meta_title')
                            ->label('Meta Title')
                            ->maxLength(70),
                        Forms\Components\Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->rows(2)
                            ->maxLength(160),
                    ])->collapsed(),
            ]);
    }

    // ==============================
    // TABLE (List view)
    // ==============================

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_url')
                    ->label('Gambar')
                    ->width(80)
                    ->height(55)
                    ->extraImgAttributes(['class' => 'rounded-md object-cover']),

                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->limit(60)
                    ->tooltip(fn (Article $r) => $r->title)
                    ->description(fn (Article $r) => $r->category?->name),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'published',
                        'warning' => 'pending_review',
                        'secondary' => 'draft',
                        'danger' => 'archived',
                    ]),

                Tables\Columns\IconColumn::make('is_ai')
                    ->label('AI')
                    ->boolean()
                    ->trueIcon('🤖')
                    ->falseIcon('✍️')
                    ->trueColor('warning')
                    ->falseColor('success'),

                Tables\Columns\TextColumn::make('views_count')
                    ->label('Views')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('Terbit')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->since(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft'          => 'Draft',
                        'pending_review' => 'Menunggu Review',
                        'published'      => 'Diterbitkan',
                        'archived'       => 'Diarsipkan',
                    ]),
                Tables\Filters\TernaryFilter::make('is_ai')
                    ->label('Sumber')
                    ->trueLabel('AI Generated')
                    ->falseLabel('Jurnalis Manual'),
                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name'),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('Lihat')
                    ->icon('🔗')
                    ->url(fn (Article $r) => route('articles.show', $r->slug))
                    ->openUrlInNewTab(),

                Tables\Actions\EditAction::make(),

                // ⚡ QUICK DELETE — The critical FR-ADM-003 feature
                Tables\Actions\Action::make('quick_delete')
                    ->label('Hapus Cepat')
                    ->icon('🗑️')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Artikel AI?')
                    ->modalDescription(fn (Article $r) => "Artikel \"{$r->title}\" akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.")
                    ->modalSubmitActionLabel('Ya, Hapus Sekarang')
                    ->visible(fn (Article $r) => $r->is_ai) // Only show for AI articles
                    ->action(function (Article $article) {
                        // Log the moderation action
                        AiModerationLog::create([
                            'action'        => 'deleted_by_admin',
                            'article_title' => $article->title,
                            'article_id'    => $article->id,
                            'admin_id'      => auth()->id(),
                            'ip_address'    => request()->ip(),
                        ]);

                        $article->delete();

                        Notification::make()
                            ->title('Artikel AI dihapus')
                            ->success()
                            ->body('Artikel berhasil dihapus dan tindakan dicatat dalam log moderasi.')
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('publish_selected')
                        ->label('Terbitkan Terpilih')
                        ->icon('✅')
                        ->action(fn ($records) => $records->each->publish())
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('published_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => \App\Filament\Resources\ArticleResource\Pages\ListArticles::route('/'),
            'create' => \App\Filament\Resources\ArticleResource\Pages\CreateArticle::route('/create'),
            'edit'   => \App\Filament\Resources\ArticleResource\Pages\EditArticle::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['category', 'author']);
    }
}
