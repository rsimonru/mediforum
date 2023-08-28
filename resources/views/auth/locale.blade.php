@php
    $langs = session('langs');
@endphp
@if(length($langs) > 1)
<div class="flex flex-row flex-nowrap w-full">
    <div class="flex flex-row w-full mb-1 flex-end text-center" style="justify-content: flex-end">
        @if(isset($langs['es']))
        <a href="/lang/es" class="dark:text-gray-500 dark:hover:text-primary p-1 text-gray-700 hover:text-primary">
            <!-- <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAACLElEQVRYhe3XXUhTYRzH8QdOd14pQZDURV1EIBRE1qauixIJGxRExsqg4kC7GL1c9UasYODpNJUyKhLOxOwipam1CdEiKSmHOpwTTILownI2SJuetnB+u6gNI4iMzXPR/vC7OPA8/D88PA/Pc4TI139fqiSs9ZKYdEuC5Uy9JCZVSViFEc0XI0T6g00blzXpvnmA8YCgUzDoWgER0y9ZCJuYeF5JYqgcIibGvNu5dHQXqqMyM+Z9oIqPga2/zf2bBJ2CoPMPgJnXFTz1HOSe+zgBTw3n92/AZa9GU2SetdTwoKEGTZHpvFVLPGjJPiCdt71n6DlbS7S4iEj5ZvTZGfoDPlrUE7TW2UkOmXOzAkRMpMImkvo0IfsRpgsL+FS8EoCEPou/7SoAqfHDuQGkwma8jdV8nYsz+MSLfvM6kw0KsbWreFWyno47lwHoe3iO+eGy7APG/bvRFBl99gvvxgYA0G83MV1YwNTqInruXwOgS7vCG3919gEjXVYOla4jmZgj1PeI3u67PG524ilZQ+fJfRlAncNGqKMq+4APATOn9277AXjZjabIaIpMs+sYmiLj+7kHfK1OYr2ludmEw+0W4p+j+NqaaLpo48YFG5oi49izBfWUjdT8N2L9B3J3CoiYYNRCMlTG1IudtDfaiHRb0QcqWBgxw+jSz//SAYsSD+7454ZZAWQzGYDhl1EeYDjAyEepWxITQpWE1S2JqBHNVUlYjf4tyZfx9R22lFx4xiWAqwAAAABJRU5ErkJggg=="> -->
            <span class="{{ (app()->getLocale() == 'es') ? 'underline font-bold':'' }}">ES</span>
        </a>
        @endif
        @if(isset($langs['en']))
        <a href="/lang/en" class="dark:text-gray-500 dark:hover:text-primary p-1 text-gray-700 hover:text-primary">
            <!-- <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAAENklEQVRYhe2XX2xTVRjAT0JiFBhkEUy6ZUGDCyUMJltDBzOQAYIRMZDMhyX+e9qDJsqTf4BE0/kycYvLiE8uSkhIJosCEjEYZpQMGJsimXabG9tAurUba9d7156t957786G7t2UtgfIgJvIlX3Lbfn9+9zvnfOerEA/lfy/VotLnE4tUoxA0CoGvqQVfUwtrSloQoj5D7d9t+/l+6bYLFzY438/384lFqlpU+kR68vRAgTGdoqLP7xtgwYJPOHFy4I4ANoSwP0QqSph6aTtGVye2hCMGz+3ox+v1O6ppJgBBt5tRl4tRl4ug2w2AppmOXedlHcuyAFDjIfS3a4lUlDhq53UAJjesSaq3hFjTIazZWQCiUZPa2uF7BtiypY/e3rjzErPtZwlv35SKv7GUaEN9CsAuTfSzBiY2ljLhWc2EZzWRmj0YA/0AmKZFa+vkXQHicUUgkAS3pnW0jz5w4k14VhN+q5ZY/zWkVMRiCY4d86cApFTEBkeYfOdNQutXEVq/ivGKdcSOfgmWhWlanDsXZXpaZQCEPJ5k0mTFSVzp5taL25w4E3ueR2//CSkVUiouXNDZvbttbr+Ienbu/JqODt0x0H8+T2jvC4yVFjNWWsxk7WuYwTEMw3KS3AawYQM2gdb0KWNlbsZKiwlWljHV8gVSm0FKxfDwDM3NIbxef9rGnnvwev00NgYZGEgay+kEkSNfMbqpjJtrVzJaWUb8zHfO2mYDMMdD3Fy7ksC6Ym4dfJ9YYNx5qba2MFu39jl7yQGwlyBXyVqBHMQ5tg8cwD4OdrB/SzP6wEOAoNudk44WFKQCFhbm7J/RCR/YJrQfNM1E00zicYVSya5mKYXSdczoFErKuwJYRgIzGsWMRrESiWQMCxIJy4lva+r2TGtEbW1hp3GMnzjF1adX8PuTBYS//cZJbN2lAnJwAP+zXn57Ip+R/fuJ67NIqWhv19i166/MRiREPS7XYdrbNaRUxLUZht97l+5lS+kpLyX2R08ysQUj12X2u2DeEpi6zuAbr9D9+BL+3LENbfA6UipGRmbZt+9G9k4opUIbvE5P1RY68xfT9/JejEgkGVBZfP9DhM2be7PehqHycgCmoiYzs2oO2CLQcIjLy5bw61NFjJ8+41T3+PFwJkDo5Gm6VhRycekibvg+xDKTiWYSirqPA/c8D9TUXCMcMZxqRH4868QdOnCQuJ5ASkVray/LlzenjmFH3mNcci3j1qmTKecpg5qaazlPRFVVfVy4qKHmrk45PMSVCg8dix/l6rYqtKG/M/tA9zMlxHr9Tvk6u3SqqvpuS57LSOb1+mk+HMQwkktiTk/T9/qrnF/4CJdWFKb1gXlDqWEo9h/4JetEnOtULEQ9Hs8RIlMzWf3qRJ4pqkWlry4Nwltx9I7J7wdAiHry85sy/OpEnlktKn0P9k/JQ/kvyD/N3B8XZTRavwAAAABJRU5ErkJggg=="> -->
            <span class="{{ (app()->getLocale() == 'en') ? 'underline font-bold':'' }}">EN</span>
        </a>
        @endif
    </div>
</div>
@endif
