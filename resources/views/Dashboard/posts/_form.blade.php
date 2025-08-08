           <div class="mb-3">
              <label for="title" class="form-label">Title</label>
              <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"  name="title" value="{{old('title',$post->title) }}">
              @error('title')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="contact_number" class="form-label">Countact number</label>
              <input type="number" class="form-control @error('contact_number') is-invalid @enderror" id="contact_number"  name="contact_number" value="{{old('contact_number',$post->contact_number) }}">
              @error('contact_number')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="Decription" class="form-label">Description</label>
              <textarea name="description" class="form-control  @error('description') is-invalid @enderror"
               id="Decription" cols="30" rows="10">{{old('description',$post->description) }}</textarea>
              @error('description')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <button type="submit" class="btn btn-success">{{$button_label ?? "submit"}}</button>
