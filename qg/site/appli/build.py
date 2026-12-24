p=open('programme.js').read()
a=open('app.html').read()
assert '<script>\n/*PROGRAMME*/' in a
a=a.replace('<script>\n/*PROGRAMME*/','<script>\n'+open('ateliers.js').read()+'\n</script>\n<script>\n'+p,1)
assert '&&' not in a, 'ampersands'
assert ']]>' not in a, 'cdata'
assert '\\' not in a, 'backslash'
open('page-appli.txt','w').write('<!-- wp:html -->\n'+a+'\n<!-- /wp:html -->')
print(len(a))
