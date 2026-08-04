# Setup our dev tooling & environment

## Laravel/Duster

https://github.com/tighten/duster

Automatically apply Tighten's default code style for Laravel apps.

### Installation

You can install the package via composer:

```bash
composer require tightenco/duster --dev
```

Optionally you can publish a GitHub Actions config:

```bash
vendor\bin\duster github-actions
```

Or you can publish Husky Hooks:

```bash
vendor\bin\duster husky-hooks
```

## How to set up Prettier On a Laravel App, Linting Tailwind Class Order and More

https://mattstauffer.com/blog/how-to-set-up-prettier-on-a-laravel-app-to-lint-tailwind-class-order-and-more/

### Installation

1. Install prettier, prettier-plugin-tailwindcss, and prettier-plugin-blade with npm install

```bash
npm install --save-dev prettier-plugin-blade@^2 prettier prettier-plugin-tailwindcss
```

2. Add a .prettierrc config file to your project root

```json
{
    "printWidth": 120,
    "semi": true,
    "singleQuote": true,
    "tabWidth": 4,
    "trailingComma": "all",
    "plugins": ["prettier-plugin-blade", "prettier-plugin-tailwindcss"],
    "overrides": [
        {
            "files": ["*.blade.php"],
            "options": {
                "parser": "blade"
            }
        }
    ]
}
```

- `printWidth`: Defines the width (in characters) you'd like your lines to reach; this is not a hard limit, but a general guideline to Prettier. Prettier recommends 80. I'm not sure what I'll land on; I'm using 120 for now because that's what was in Jason's original config file.
- `semi`: Adds semicolons at the end of all lines in JavaScript
- `singleQuote`: Uses single quotes when possible in JavaScript
- `tabWidth`: Sets the number of spaces in each level of indentation.
- `trailingComma`: Defines when to put trailing commas in multiline structures

3. Add a `.prettierignore` file to your project root

```bash
node_modules
dist
.env*
vendor/
/vendor
public/
.git
**/.git
package-lock.json
composer.lock
```

4. Create an NPM script to run Prettier

```json
{
    // ...
    "scripts": {
        // ...
        "format": "npx prettier --write resources/"
    }
    // ...
}
```

5. Trigger Prettier on Git actions with Husky (in lint-staged.config.js)

```js
export default {
    '**/*': 'prettier --write --ignore-unknown',
};
```

6. Run Prettier in GitHub Actions

Follow the link: https://mskelton.medium.com/auto-formatting-code-using-prettier-and-github-actions-ed458f58b7df

Create a GitHub Actions workflow file in `.github\workflows\prettier-write.yml`

```yml
name: Format
on:
    pull_request:
        branches: [main]
jobs:
    format:
        runs-on: ubuntu-latest
        steps:
            - uses: actions/checkout@v2
              with:
                  ref: ${{ github.head_ref }}
            - uses: actions/setup-node@v2
              with:
                  node-version: '14.x'
            - run: npm ci
            - run: npm run format
            - name: Commit changes
              uses: stefanzweifel/git-auto-commit-action@v4
              with:
                  commit_message: Apply formatting changes
                  branch: ${{ github.head_ref }}
```

## Notes:

### Get detailed help for an artisan command

```bash
php artisan help make:model
```
