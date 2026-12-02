<?php
// Configuración central: los cinco módulos comparten el mismo motor CRUD.
$entities = [
 'usuarios' => [
  'title'=>'Usuarios','table'=>'usuarios','singular'=>'usuario',
  'fields'=>[
   'nombre'=>['label'=>'Nombre completo','type'=>'text','required'=>true],
   'correo'=>['label'=>'Correo electrónico','type'=>'email','required'=>true],
   'clave'=>['label'=>'Contraseña','type'=>'password','required'=>false,'write_only'=>true],
   'rol'=>['label'=>'Rol','type'=>'select','options'=>['Administrador'=>'Administrador','Empleado'=>'Empleado'],'required'=>true]
  ],
  'columns'=>['id'=>'ID','nombre'=>'Nombre','correo'=>'Correo','rol'=>'Rol','creado_en'=>'Registro'],
  'search'=>['nombre','correo']
 ],
 'clientes' => [
  'title'=>'Clientes','table'=>'clientes','singular'=>'cliente',
  'fields'=>[
   'nombre'=>['label'=>'Nombre completo','type'=>'text','required'=>true],
   'cedula'=>['label'=>'Cédula','type'=>'text','required'=>true],
   'telefono'=>['label'=>'Teléfono','type'=>'text'],
   'correo'=>['label'=>'Correo electrónico','type'=>'email'],
   'direccion'=>['label'=>'Dirección','type'=>'text']
  ],
  'columns'=>['id'=>'ID','nombre'=>'Nombre','cedula'=>'Cédula','telefono'=>'Teléfono','correo'=>'Correo'],
  'search'=>['nombre','cedula','correo']
 ],
 'proveedores' => [
  'title'=>'Proveedores','table'=>'proveedores','singular'=>'proveedor',
  'fields'=>[
   'empresa'=>['label'=>'Nombre de empresa','type'=>'text','required'=>true],
   'contacto'=>['label'=>'Persona de contacto','type'=>'text','required'=>true],
   'telefono'=>['label'=>'Teléfono','type'=>'text'],
   'correo'=>['label'=>'Correo electrónico','type'=>'email'],
   'direccion'=>['label'=>'Dirección','type'=>'text']
  ],
  'columns'=>['id'=>'ID','empresa'=>'Empresa','contacto'=>'Contacto','telefono'=>'Teléfono','correo'=>'Correo'],
  'search'=>['empresa','contacto','correo']
 ],
 'categorias' => [
  'title'=>'Categorías','table'=>'categorias','singular'=>'categoría',
  'fields'=>[
   'nombre'=>['label'=>'Nombre de categoría','type'=>'text','required'=>true],
   'descripcion'=>['label'=>'Descripción','type'=>'textarea']
  ],
  'columns'=>['id'=>'ID','nombre'=>'Categoría','descripcion'=>'Descripción','creado_en'=>'Registro'],
  'search'=>['nombre','descripcion']
 ],
 'productos' => [
  'title'=>'Productos','table'=>'productos','singular'=>'producto',
  'fields'=>[
   'nombre'=>['label'=>'Nombre del producto','type'=>'text','required'=>true],
   'descripcion'=>['label'=>'Descripción','type'=>'textarea'],
   'precio'=>['label'=>'Precio ($)','type'=>'number','step'=>'0.01','required'=>true],
   'stock'=>['label'=>'Existencias','type'=>'number','step'=>'1','required'=>true],
   'categoria_id'=>['label'=>'Categoría','type'=>'dbselect','source'=>'categorias','display'=>'nombre'],
   'proveedor_id'=>['label'=>'Proveedor','type'=>'dbselect','source'=>'proveedores','display'=>'empresa']
  ],
  'columns'=>['id'=>'ID','nombre'=>'Producto','precio'=>'Precio','stock'=>'Stock','categoria'=>'Categoría','proveedor'=>'Proveedor'],
  'search'=>['nombre','descripcion']
 ]
];
