package com.example.easygymapp;

import android.content.Context;

import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.toolbox.Volley;

/** Uma unica fila de pedidos Volley para a app toda. A rede corre fora da thread da interface. */
public class VolleySingleton {
    private static VolleySingleton instance;
    private final RequestQueue queue;

    private VolleySingleton(Context context) {
        queue = Volley.newRequestQueue(context.getApplicationContext());
    }

    public static synchronized VolleySingleton getInstance(Context context) {
        if (instance == null) {
            instance = new VolleySingleton(context);
        }
        return instance;
    }

    public <T> void add(Request<T> request) {
        queue.add(request);
    }
}