<header>
  <section>
    <!-- Default Nav -->
    <div class="hidden sm:flex justify-between max-w-screen-2xl mx-auto p-8">
      <a href="index.php" class="text-5xl font-extralight italic">
        <span class="logo-font not-italic">Woo</span>Zlecenia</a>
      <nav>
        <ul class="uk-nav uk-nav-secondary">
          <div class="flex space-x-2">
            <li class="uk-active">
              <a class="uk-btn uk-btn-default" href="index.php">Home</a>
            </li>
            <li class="uk-active">
              <a class="uk-btn uk-btn-default" href="orders.php">Ogłoszenia</a>
            </li>
            <li class="uk-active">
              <?php if (isset($user)) {
                  if ($user['user_type'] == "admin") {
                ?>
              <a class="uk-btn uk-btn-default" href="account-admin.php">Twoje konto <uk-icon class="ml-1" icon="user">
                </uk-icon>
              </a>
              <?php }
                  else { ?>
              <a class="uk-btn uk-btn-default" href="account.php">
                Twoje konto <uk-icon class="ml-1" icon="user"></uk-icon>
              </a>
              <?php
                  }
                }
                else { ?>
              <a class="uk-btn uk-btn-default" href="login.php">Twoje konto
              </a>
              <?php }
              ?>
            </li>
            <li class="uk-active">
              <?php 
                if (isset($user)) {
                ?>
              <a class="uk-btn uk-btn-default" href="addOrder.php">
                Dodaj ogłoszenie
              </a>
              <?php
                } else {
                  ?>
              <a class="uk-btn uk-btn-default" href="login.php">
                Dodaj ogłoszenie
              </a>
              <?php 
                }
              ?>
            </li>
            <li>
              <!-- Customizacja -->
              <div class="uk-inline">
                <button class="uk-btn uk-btn-default p-3">
                  <uk-icon icon="palette"></uk-icon>
                </button>
                <div class="uk-card uk-card-body uk-drop w-96" data-uk-drop="mode: click; offset: 6">
                  <div class="uk-h3">Customize</div>
                  <p class="mb-4 mt-1 text-sm text-muted-foreground">
                    Customize your browser theme.
                  </p>
                  <uk-theme-switcher id="theme-switcher">
                    <select hidden>
                      <optgroup data-key="theme" label="Theme">
                        <option data-hex="#52525b" value="uk-theme-zinc" selected>
                          Zinc
                        </option>
                        <option data-hex="#64748b" value="uk-theme-slate">
                          Slate
                        </option>
                        <option data-hex="#78716c" value="uk-theme-stone">
                          Stone
                        </option>
                        <option data-hex="#6b7280" value="uk-theme-gray">
                          Gray
                        </option>
                        <option data-hex="#737373" value="uk-theme-neutral">
                          Neutral
                        </option>
                        <option data-hex="#dc2626" value="uk-theme-red">
                          Red
                        </option>
                        <option data-hex="#e11d48" value="uk-theme-rose">
                          Rose
                        </option>
                        <option data-hex="#f97316" value="uk-theme-orange">
                          Orange
                        </option>
                        <option data-hex="#16a34a" value="uk-theme-green">
                          Green
                        </option>
                        <option data-hex="#2563eb" value="uk-theme-blue">
                          Blue
                        </option>
                        <option data-hex="#facc15" value="uk-theme-yellow">
                          Yellow
                        </option>
                        <option data-hex="#7c3aed" value="uk-theme-violet">
                          Violet
                        </option>
                      </optgroup>
                      <optgroup data-key="mode" label="Mode">
                        <option data-icon="sun" value="light">Light</option>
                        <option data-icon="moon" value="dark">Dark</option>
                      </optgroup>
                    </select>
                  </uk-theme-switcher>
                </div>
              </div>
            </li>
          </div>
        </ul>
      </nav>
    </div>

    <!-- Hum Menu -->
    <div class="sm:hidden flex justify-between max-w-screen-2xl mx-auto p-8">
      <a href="index.php" class="text-3xl font-extralight italic">
        <span class="logo-font not-italic">Woo</span>Zlecenia</a>
      <div class="flex space-x-3">
        <!-- Customizacja -->
        <div class="uk-inline">
          <button class="uk-btn uk-btn-default p-3">
            <uk-icon icon="palette"></uk-icon>
          </button>
          <div class="uk-card uk-card-body uk-drop w-96" data-uk-drop="mode: click; offset: 6">
            <div class="uk-h3">Customize</div>
            <p class="mb-4 mt-1 text-sm text-muted-foreground">
              Customize your browser theme.
            </p>
            <uk-theme-switcher id="theme-switcher">
              <select hidden>
                <optgroup data-key="theme" label="Theme">
                  <option data-hex="#52525b" value="uk-theme-zinc" selected>
                    Zinc
                  </option>
                  <option data-hex="#64748b" value="uk-theme-slate">
                    Slate
                  </option>
                  <option data-hex="#78716c" value="uk-theme-stone">
                    Stone
                  </option>
                  <option data-hex="#6b7280" value="uk-theme-gray">Gray</option>
                  <option data-hex="#737373" value="uk-theme-neutral">
                    Neutral
                  </option>
                  <option data-hex="#dc2626" value="uk-theme-red">Red</option>
                  <option data-hex="#e11d48" value="uk-theme-rose">Rose</option>
                  <option data-hex="#f97316" value="uk-theme-orange">
                    Orange
                  </option>
                  <option data-hex="#16a34a" value="uk-theme-green">
                    Green
                  </option>
                  <option data-hex="#2563eb" value="uk-theme-blue">Blue</option>
                  <option data-hex="#facc15" value="uk-theme-yellow">
                    Yellow
                  </option>
                  <option data-hex="#7c3aed" value="uk-theme-violet">
                    Violet
                  </option>
                </optgroup>
                <optgroup data-key="mode" label="Mode">
                  <option data-icon="sun" value="light">Light</option>
                  <option data-icon="moon" value="dark">Dark</option>
                </optgroup>
              </select>
            </uk-theme-switcher>
          </div>
        </div>
        <nav class="sm:hidden">
          <a href="#offcanvas-slide" class="uk-btn uk-btn-default p-3" data-uk-toggle>
            <uk-icon icon="menu"></uk-icon>
          </a>
          <div class="uk-offcanvas" id="offcanvas-slide" data-uk-offcanvas="flip: true; overlay: true">
            <div class="uk-offcanvas-bar">
              <hr class="uk-hr my-3" />
              <ul class="uk-nav uk-nav-primary">
                <li><a href="index.php">Home</a></li>
                <li><a href="orders.php">Ogłoszenia</a></li>
                <li>
                  <?php if (isset($user)) {
                  if ($user['user_type'] == "admin") {
                ?>
                  <a href="account-admin.php">Twoje konto <uk-icon class="ml-1" icon="user">
                    </uk-icon>
                  </a>
                  <?php }
                  else { ?>
                  <a href="account.php">
                    Twoje konto <uk-icon class="ml-1" icon="user"></uk-icon>
                  </a>
                  <?php
                  }
                }
                else { ?>
                  <a href="login.php">Twoje konto
                  </a>
                  <?php }
              ?>
                </li>
                <li>
                  <?php 
                if (isset($user)) {
                ?>
                  <a href="addOrder.php">
                    Dodaj ogłoszenie
                  </a>
                  <?php
                } else {
                  ?>
                  <a href="login.php">
                    Dodaj ogłoszenie
                  </a>
                  <?php 
                }
              ?>
                </li>
              </ul>
            </div>
          </div>
        </nav>
      </div>
    </div>
    <hr class="uk-hr" />
  </section>
</header>