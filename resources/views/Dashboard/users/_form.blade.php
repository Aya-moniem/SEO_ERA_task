           <div class="mb-3">
              <label for="username" class="form-label">UserName</label>
              <input type="text" class="form-control @error('username') is-invalid @enderror" id="username"  name="username" value="{{old('username',$user->username) }}">
              @error('username')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
             <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"  name="email" value="{{old('email',$user->email) }}">
              @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
              <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"  name="password" value="{{old('password',$user->password) }}">
              @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="mb-3">
              <label for="mobile" class="form-label">Mobile</label>
              <input type="number" class="form-control @error('mobile') is-invalid @enderror" id="mobile"  name="mobile" value="{{old('mobile',$user->mobile) }}">
              @error('mobile')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
           

            <button type="submit" class="btn btn-success">{{$button_label ?? "submit"}}</button>
