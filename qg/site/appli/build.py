p=open('programme.js').read()
a=open('app.html').read().replace('/*PROGRAMME*/',p)
assert '&&' not in a, 'ampersands'
assert '\\' not in a, 'backslash'
open('page-appli.txt','w').write('<!-- wp:html -->\n'+a+'\n<!-- /wp:html -->')
print(len(a))
