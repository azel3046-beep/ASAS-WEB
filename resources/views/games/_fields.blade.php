{{-- Dipakai oleh form user (upload) dan form admin (kelola produk) --}}
<div class="form-grid">
    <div>
        <label class="dropzone" id="dropzone" @if($game?->cover_url) style="background-image:url('{{ $game->cover_url }}')" @endif>
            <input type="file" name="cover" id="coverInput" accept="image/*" hidden>
            <span class="dz-label" @if($game?->cover_url) style="display:none" @endif>
                <x-icon name="image" :size="22" />
                <span>Pilih cover game</span>
            </span>
        </label>
        @error('cover')<small class="err">{{ $message }}</small>@enderror

        <div class="field mt">
            <label for="screenshots">Screenshot tambahan (opsional, maks. 3)</label>
            <div class="input"><x-icon name="image" :size="14" /><input id="screenshots" type="file" name="screenshots[]" accept="image/*" multiple></div>
            @error('screenshots')<small class="err">{{ $message }}</small>@enderror
            @error('screenshots.*')<small class="err">{{ $message }}</small>@enderror
        </div>
    </div>

    <div class="stack">
        <div class="field">
            <label for="title">Judul</label>
            <div class="input"><x-icon name="at" :size="14" /><input id="title" name="title" value="{{ old('title', $game?->title) }}" placeholder="Judul game" required></div>
            @error('title')<small class="err">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="category_id">Kategori</label>
            <div class="input"><x-icon name="tag" :size="14" />
                <select id="category_id" name="category_id" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $game?->category_id) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            @error('category_id')<small class="err">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="description">Deskripsi</label>
            <div class="input input-area"><x-icon name="pencil" :size="14" /><textarea id="description" name="description" rows="4" placeholder="Ceritakan game kamu...">{{ old('description', $game?->description) }}</textarea></div>
            @error('description')<small class="err">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="itch_url">Link itch.io</label>
            <div class="input"><x-icon name="link" :size="14" /><input id="itch_url" type="url" name="itch_url" value="{{ old('itch_url', $game?->itch_url) }}" placeholder="https://nama.itch.io/game" required></div>
            @error('itch_url')<small class="err">{{ $message }}</small>@enderror
        </div>

        <button type="submit" class="btn btn-block">Simpan</button>
    </div>
</div>
